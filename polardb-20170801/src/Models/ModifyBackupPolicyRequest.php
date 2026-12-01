<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Polardb\V20170801\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Polardb\V20170801\Models\ModifyBackupPolicyRequest\advancedDataPolicies;

class ModifyBackupPolicyRequest extends Model
{
    /**
     * @var advancedDataPolicies[]
     */
    public $advancedDataPolicies;

    /**
     * @var string
     */
    public $backupFrequency;

    /**
     * @var string
     */
    public $backupPolicyLevel;

    /**
     * @var string
     */
    public $backupRetentionPolicyOnClusterDeletion;

    /**
     * @var string
     */
    public $clientToken;

    /**
     * @var string
     */
    public $DBClusterId;

    /**
     * @var string
     */
    public $dataLevel1BackupFrequency;

    /**
     * @var string
     */
    public $dataLevel1BackupPeriod;

    /**
     * @var string
     */
    public $dataLevel1BackupRetentionPeriod;

    /**
     * @var string
     */
    public $dataLevel1BackupTime;

    /**
     * @var string
     */
    public $dataLevel2BackupAnotherRegionRegion;

    /**
     * @var string
     */
    public $dataLevel2BackupAnotherRegionRetentionPeriod;

    /**
     * @var string
     */
    public $dataLevel2BackupPeriod;

    /**
     * @var string
     */
    public $dataLevel2BackupRetentionPeriod;

    /**
     * @var bool
     */
    public $dryRun;

    /**
     * @var string
     */
    public $ownerAccount;

    /**
     * @var int
     */
    public $ownerId;

    /**
     * @var string
     */
    public $preferredBackupPeriod;

    /**
     * @var string
     */
    public $preferredBackupTime;

    /**
     * @var string
     */
    public $resourceOwnerAccount;

    /**
     * @var int
     */
    public $resourceOwnerId;
    protected $_name = [
        'advancedDataPolicies' => 'AdvancedDataPolicies',
        'backupFrequency' => 'BackupFrequency',
        'backupPolicyLevel' => 'BackupPolicyLevel',
        'backupRetentionPolicyOnClusterDeletion' => 'BackupRetentionPolicyOnClusterDeletion',
        'clientToken' => 'ClientToken',
        'DBClusterId' => 'DBClusterId',
        'dataLevel1BackupFrequency' => 'DataLevel1BackupFrequency',
        'dataLevel1BackupPeriod' => 'DataLevel1BackupPeriod',
        'dataLevel1BackupRetentionPeriod' => 'DataLevel1BackupRetentionPeriod',
        'dataLevel1BackupTime' => 'DataLevel1BackupTime',
        'dataLevel2BackupAnotherRegionRegion' => 'DataLevel2BackupAnotherRegionRegion',
        'dataLevel2BackupAnotherRegionRetentionPeriod' => 'DataLevel2BackupAnotherRegionRetentionPeriod',
        'dataLevel2BackupPeriod' => 'DataLevel2BackupPeriod',
        'dataLevel2BackupRetentionPeriod' => 'DataLevel2BackupRetentionPeriod',
        'dryRun' => 'DryRun',
        'ownerAccount' => 'OwnerAccount',
        'ownerId' => 'OwnerId',
        'preferredBackupPeriod' => 'PreferredBackupPeriod',
        'preferredBackupTime' => 'PreferredBackupTime',
        'resourceOwnerAccount' => 'ResourceOwnerAccount',
        'resourceOwnerId' => 'ResourceOwnerId',
    ];

    public function validate()
    {
        if (\is_array($this->advancedDataPolicies)) {
            Model::validateArray($this->advancedDataPolicies);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->advancedDataPolicies) {
            if (\is_array($this->advancedDataPolicies)) {
                $res['AdvancedDataPolicies'] = [];
                $n1 = 0;
                foreach ($this->advancedDataPolicies as $item1) {
                    $res['AdvancedDataPolicies'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->backupFrequency) {
            $res['BackupFrequency'] = $this->backupFrequency;
        }

        if (null !== $this->backupPolicyLevel) {
            $res['BackupPolicyLevel'] = $this->backupPolicyLevel;
        }

        if (null !== $this->backupRetentionPolicyOnClusterDeletion) {
            $res['BackupRetentionPolicyOnClusterDeletion'] = $this->backupRetentionPolicyOnClusterDeletion;
        }

        if (null !== $this->clientToken) {
            $res['ClientToken'] = $this->clientToken;
        }

        if (null !== $this->DBClusterId) {
            $res['DBClusterId'] = $this->DBClusterId;
        }

        if (null !== $this->dataLevel1BackupFrequency) {
            $res['DataLevel1BackupFrequency'] = $this->dataLevel1BackupFrequency;
        }

        if (null !== $this->dataLevel1BackupPeriod) {
            $res['DataLevel1BackupPeriod'] = $this->dataLevel1BackupPeriod;
        }

        if (null !== $this->dataLevel1BackupRetentionPeriod) {
            $res['DataLevel1BackupRetentionPeriod'] = $this->dataLevel1BackupRetentionPeriod;
        }

        if (null !== $this->dataLevel1BackupTime) {
            $res['DataLevel1BackupTime'] = $this->dataLevel1BackupTime;
        }

        if (null !== $this->dataLevel2BackupAnotherRegionRegion) {
            $res['DataLevel2BackupAnotherRegionRegion'] = $this->dataLevel2BackupAnotherRegionRegion;
        }

        if (null !== $this->dataLevel2BackupAnotherRegionRetentionPeriod) {
            $res['DataLevel2BackupAnotherRegionRetentionPeriod'] = $this->dataLevel2BackupAnotherRegionRetentionPeriod;
        }

        if (null !== $this->dataLevel2BackupPeriod) {
            $res['DataLevel2BackupPeriod'] = $this->dataLevel2BackupPeriod;
        }

        if (null !== $this->dataLevel2BackupRetentionPeriod) {
            $res['DataLevel2BackupRetentionPeriod'] = $this->dataLevel2BackupRetentionPeriod;
        }

        if (null !== $this->dryRun) {
            $res['DryRun'] = $this->dryRun;
        }

        if (null !== $this->ownerAccount) {
            $res['OwnerAccount'] = $this->ownerAccount;
        }

        if (null !== $this->ownerId) {
            $res['OwnerId'] = $this->ownerId;
        }

        if (null !== $this->preferredBackupPeriod) {
            $res['PreferredBackupPeriod'] = $this->preferredBackupPeriod;
        }

        if (null !== $this->preferredBackupTime) {
            $res['PreferredBackupTime'] = $this->preferredBackupTime;
        }

        if (null !== $this->resourceOwnerAccount) {
            $res['ResourceOwnerAccount'] = $this->resourceOwnerAccount;
        }

        if (null !== $this->resourceOwnerId) {
            $res['ResourceOwnerId'] = $this->resourceOwnerId;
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
        if (isset($map['AdvancedDataPolicies'])) {
            if (!empty($map['AdvancedDataPolicies'])) {
                $model->advancedDataPolicies = [];
                $n1 = 0;
                foreach ($map['AdvancedDataPolicies'] as $item1) {
                    $model->advancedDataPolicies[$n1] = advancedDataPolicies::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['BackupFrequency'])) {
            $model->backupFrequency = $map['BackupFrequency'];
        }

        if (isset($map['BackupPolicyLevel'])) {
            $model->backupPolicyLevel = $map['BackupPolicyLevel'];
        }

        if (isset($map['BackupRetentionPolicyOnClusterDeletion'])) {
            $model->backupRetentionPolicyOnClusterDeletion = $map['BackupRetentionPolicyOnClusterDeletion'];
        }

        if (isset($map['ClientToken'])) {
            $model->clientToken = $map['ClientToken'];
        }

        if (isset($map['DBClusterId'])) {
            $model->DBClusterId = $map['DBClusterId'];
        }

        if (isset($map['DataLevel1BackupFrequency'])) {
            $model->dataLevel1BackupFrequency = $map['DataLevel1BackupFrequency'];
        }

        if (isset($map['DataLevel1BackupPeriod'])) {
            $model->dataLevel1BackupPeriod = $map['DataLevel1BackupPeriod'];
        }

        if (isset($map['DataLevel1BackupRetentionPeriod'])) {
            $model->dataLevel1BackupRetentionPeriod = $map['DataLevel1BackupRetentionPeriod'];
        }

        if (isset($map['DataLevel1BackupTime'])) {
            $model->dataLevel1BackupTime = $map['DataLevel1BackupTime'];
        }

        if (isset($map['DataLevel2BackupAnotherRegionRegion'])) {
            $model->dataLevel2BackupAnotherRegionRegion = $map['DataLevel2BackupAnotherRegionRegion'];
        }

        if (isset($map['DataLevel2BackupAnotherRegionRetentionPeriod'])) {
            $model->dataLevel2BackupAnotherRegionRetentionPeriod = $map['DataLevel2BackupAnotherRegionRetentionPeriod'];
        }

        if (isset($map['DataLevel2BackupPeriod'])) {
            $model->dataLevel2BackupPeriod = $map['DataLevel2BackupPeriod'];
        }

        if (isset($map['DataLevel2BackupRetentionPeriod'])) {
            $model->dataLevel2BackupRetentionPeriod = $map['DataLevel2BackupRetentionPeriod'];
        }

        if (isset($map['DryRun'])) {
            $model->dryRun = $map['DryRun'];
        }

        if (isset($map['OwnerAccount'])) {
            $model->ownerAccount = $map['OwnerAccount'];
        }

        if (isset($map['OwnerId'])) {
            $model->ownerId = $map['OwnerId'];
        }

        if (isset($map['PreferredBackupPeriod'])) {
            $model->preferredBackupPeriod = $map['PreferredBackupPeriod'];
        }

        if (isset($map['PreferredBackupTime'])) {
            $model->preferredBackupTime = $map['PreferredBackupTime'];
        }

        if (isset($map['ResourceOwnerAccount'])) {
            $model->resourceOwnerAccount = $map['ResourceOwnerAccount'];
        }

        if (isset($map['ResourceOwnerId'])) {
            $model->resourceOwnerId = $map['ResourceOwnerId'];
        }

        return $model;
    }
}
