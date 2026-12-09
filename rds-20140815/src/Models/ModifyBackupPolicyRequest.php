<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Rds\V20140815\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Rds\V20140815\Models\ModifyBackupPolicyRequest\advancedDataPolicies;
use AlibabaCloud\SDK\Rds\V20140815\Models\ModifyBackupPolicyRequest\advancedLogPolicies;

class ModifyBackupPolicyRequest extends Model
{
    /**
     * @var advancedDataPolicies[]
     */
    public $advancedDataPolicies;

    /**
     * @var advancedLogPolicies[]
     */
    public $advancedLogPolicies;

    /**
     * @var int
     */
    public $archiveBackupKeepCount;

    /**
     * @var string
     */
    public $archiveBackupKeepPolicy;

    /**
     * @var string
     */
    public $archiveBackupRetentionPeriod;

    /**
     * @var string
     */
    public $backupInterval;

    /**
     * @var string
     */
    public $backupLog;

    /**
     * @var string
     */
    public $backupMethod;

    /**
     * @var string
     */
    public $backupPolicyMode;

    /**
     * @var int
     */
    public $backupPriority;

    /**
     * @var string
     */
    public $backupRetentionPeriod;

    /**
     * @var string
     */
    public $category;

    /**
     * @var string
     */
    public $compressType;

    /**
     * @var string
     */
    public $DBInstanceId;

    /**
     * @var bool
     */
    public $disablePublicAccess;

    /**
     * @var int
     */
    public $enableAdvancedBackupPolicy;

    /**
     * @var string
     */
    public $enableBackupLog;

    /**
     * @var bool
     */
    public $enableImmutableBackup;

    /**
     * @var bool
     */
    public $enableIncrementDataBackup;

    /**
     * @var bool
     */
    public $enablePitrProtection;

    /**
     * @var int
     */
    public $highFrequencyBackupRetentionPeriod;

    /**
     * @var string
     */
    public $highSpaceUsageProtection;

    /**
     * @var int
     */
    public $incBackupInterval;

    /**
     * @var int
     */
    public $incrementBackupRetentionPeriod;

    /**
     * @var string
     */
    public $localLogRetentionHours;

    /**
     * @var string
     */
    public $localLogRetentionSpace;

    /**
     * @var string
     */
    public $logBackupFrequency;

    /**
     * @var int
     */
    public $logBackupLocalRetentionNumber;

    /**
     * @var string
     */
    public $logBackupRetentionPeriod;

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
    public $releasedKeepPolicy;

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
        'advancedLogPolicies' => 'AdvancedLogPolicies',
        'archiveBackupKeepCount' => 'ArchiveBackupKeepCount',
        'archiveBackupKeepPolicy' => 'ArchiveBackupKeepPolicy',
        'archiveBackupRetentionPeriod' => 'ArchiveBackupRetentionPeriod',
        'backupInterval' => 'BackupInterval',
        'backupLog' => 'BackupLog',
        'backupMethod' => 'BackupMethod',
        'backupPolicyMode' => 'BackupPolicyMode',
        'backupPriority' => 'BackupPriority',
        'backupRetentionPeriod' => 'BackupRetentionPeriod',
        'category' => 'Category',
        'compressType' => 'CompressType',
        'DBInstanceId' => 'DBInstanceId',
        'disablePublicAccess' => 'DisablePublicAccess',
        'enableAdvancedBackupPolicy' => 'EnableAdvancedBackupPolicy',
        'enableBackupLog' => 'EnableBackupLog',
        'enableImmutableBackup' => 'EnableImmutableBackup',
        'enableIncrementDataBackup' => 'EnableIncrementDataBackup',
        'enablePitrProtection' => 'EnablePitrProtection',
        'highFrequencyBackupRetentionPeriod' => 'HighFrequencyBackupRetentionPeriod',
        'highSpaceUsageProtection' => 'HighSpaceUsageProtection',
        'incBackupInterval' => 'IncBackupInterval',
        'incrementBackupRetentionPeriod' => 'IncrementBackupRetentionPeriod',
        'localLogRetentionHours' => 'LocalLogRetentionHours',
        'localLogRetentionSpace' => 'LocalLogRetentionSpace',
        'logBackupFrequency' => 'LogBackupFrequency',
        'logBackupLocalRetentionNumber' => 'LogBackupLocalRetentionNumber',
        'logBackupRetentionPeriod' => 'LogBackupRetentionPeriod',
        'ownerAccount' => 'OwnerAccount',
        'ownerId' => 'OwnerId',
        'preferredBackupPeriod' => 'PreferredBackupPeriod',
        'preferredBackupTime' => 'PreferredBackupTime',
        'releasedKeepPolicy' => 'ReleasedKeepPolicy',
        'resourceOwnerAccount' => 'ResourceOwnerAccount',
        'resourceOwnerId' => 'ResourceOwnerId',
    ];

    public function validate()
    {
        if (\is_array($this->advancedDataPolicies)) {
            Model::validateArray($this->advancedDataPolicies);
        }
        if (\is_array($this->advancedLogPolicies)) {
            Model::validateArray($this->advancedLogPolicies);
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

        if (null !== $this->advancedLogPolicies) {
            if (\is_array($this->advancedLogPolicies)) {
                $res['AdvancedLogPolicies'] = [];
                $n1 = 0;
                foreach ($this->advancedLogPolicies as $item1) {
                    $res['AdvancedLogPolicies'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->archiveBackupKeepCount) {
            $res['ArchiveBackupKeepCount'] = $this->archiveBackupKeepCount;
        }

        if (null !== $this->archiveBackupKeepPolicy) {
            $res['ArchiveBackupKeepPolicy'] = $this->archiveBackupKeepPolicy;
        }

        if (null !== $this->archiveBackupRetentionPeriod) {
            $res['ArchiveBackupRetentionPeriod'] = $this->archiveBackupRetentionPeriod;
        }

        if (null !== $this->backupInterval) {
            $res['BackupInterval'] = $this->backupInterval;
        }

        if (null !== $this->backupLog) {
            $res['BackupLog'] = $this->backupLog;
        }

        if (null !== $this->backupMethod) {
            $res['BackupMethod'] = $this->backupMethod;
        }

        if (null !== $this->backupPolicyMode) {
            $res['BackupPolicyMode'] = $this->backupPolicyMode;
        }

        if (null !== $this->backupPriority) {
            $res['BackupPriority'] = $this->backupPriority;
        }

        if (null !== $this->backupRetentionPeriod) {
            $res['BackupRetentionPeriod'] = $this->backupRetentionPeriod;
        }

        if (null !== $this->category) {
            $res['Category'] = $this->category;
        }

        if (null !== $this->compressType) {
            $res['CompressType'] = $this->compressType;
        }

        if (null !== $this->DBInstanceId) {
            $res['DBInstanceId'] = $this->DBInstanceId;
        }

        if (null !== $this->disablePublicAccess) {
            $res['DisablePublicAccess'] = $this->disablePublicAccess;
        }

        if (null !== $this->enableAdvancedBackupPolicy) {
            $res['EnableAdvancedBackupPolicy'] = $this->enableAdvancedBackupPolicy;
        }

        if (null !== $this->enableBackupLog) {
            $res['EnableBackupLog'] = $this->enableBackupLog;
        }

        if (null !== $this->enableImmutableBackup) {
            $res['EnableImmutableBackup'] = $this->enableImmutableBackup;
        }

        if (null !== $this->enableIncrementDataBackup) {
            $res['EnableIncrementDataBackup'] = $this->enableIncrementDataBackup;
        }

        if (null !== $this->enablePitrProtection) {
            $res['EnablePitrProtection'] = $this->enablePitrProtection;
        }

        if (null !== $this->highFrequencyBackupRetentionPeriod) {
            $res['HighFrequencyBackupRetentionPeriod'] = $this->highFrequencyBackupRetentionPeriod;
        }

        if (null !== $this->highSpaceUsageProtection) {
            $res['HighSpaceUsageProtection'] = $this->highSpaceUsageProtection;
        }

        if (null !== $this->incBackupInterval) {
            $res['IncBackupInterval'] = $this->incBackupInterval;
        }

        if (null !== $this->incrementBackupRetentionPeriod) {
            $res['IncrementBackupRetentionPeriod'] = $this->incrementBackupRetentionPeriod;
        }

        if (null !== $this->localLogRetentionHours) {
            $res['LocalLogRetentionHours'] = $this->localLogRetentionHours;
        }

        if (null !== $this->localLogRetentionSpace) {
            $res['LocalLogRetentionSpace'] = $this->localLogRetentionSpace;
        }

        if (null !== $this->logBackupFrequency) {
            $res['LogBackupFrequency'] = $this->logBackupFrequency;
        }

        if (null !== $this->logBackupLocalRetentionNumber) {
            $res['LogBackupLocalRetentionNumber'] = $this->logBackupLocalRetentionNumber;
        }

        if (null !== $this->logBackupRetentionPeriod) {
            $res['LogBackupRetentionPeriod'] = $this->logBackupRetentionPeriod;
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

        if (null !== $this->releasedKeepPolicy) {
            $res['ReleasedKeepPolicy'] = $this->releasedKeepPolicy;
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

        if (isset($map['AdvancedLogPolicies'])) {
            if (!empty($map['AdvancedLogPolicies'])) {
                $model->advancedLogPolicies = [];
                $n1 = 0;
                foreach ($map['AdvancedLogPolicies'] as $item1) {
                    $model->advancedLogPolicies[$n1] = advancedLogPolicies::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['ArchiveBackupKeepCount'])) {
            $model->archiveBackupKeepCount = $map['ArchiveBackupKeepCount'];
        }

        if (isset($map['ArchiveBackupKeepPolicy'])) {
            $model->archiveBackupKeepPolicy = $map['ArchiveBackupKeepPolicy'];
        }

        if (isset($map['ArchiveBackupRetentionPeriod'])) {
            $model->archiveBackupRetentionPeriod = $map['ArchiveBackupRetentionPeriod'];
        }

        if (isset($map['BackupInterval'])) {
            $model->backupInterval = $map['BackupInterval'];
        }

        if (isset($map['BackupLog'])) {
            $model->backupLog = $map['BackupLog'];
        }

        if (isset($map['BackupMethod'])) {
            $model->backupMethod = $map['BackupMethod'];
        }

        if (isset($map['BackupPolicyMode'])) {
            $model->backupPolicyMode = $map['BackupPolicyMode'];
        }

        if (isset($map['BackupPriority'])) {
            $model->backupPriority = $map['BackupPriority'];
        }

        if (isset($map['BackupRetentionPeriod'])) {
            $model->backupRetentionPeriod = $map['BackupRetentionPeriod'];
        }

        if (isset($map['Category'])) {
            $model->category = $map['Category'];
        }

        if (isset($map['CompressType'])) {
            $model->compressType = $map['CompressType'];
        }

        if (isset($map['DBInstanceId'])) {
            $model->DBInstanceId = $map['DBInstanceId'];
        }

        if (isset($map['DisablePublicAccess'])) {
            $model->disablePublicAccess = $map['DisablePublicAccess'];
        }

        if (isset($map['EnableAdvancedBackupPolicy'])) {
            $model->enableAdvancedBackupPolicy = $map['EnableAdvancedBackupPolicy'];
        }

        if (isset($map['EnableBackupLog'])) {
            $model->enableBackupLog = $map['EnableBackupLog'];
        }

        if (isset($map['EnableImmutableBackup'])) {
            $model->enableImmutableBackup = $map['EnableImmutableBackup'];
        }

        if (isset($map['EnableIncrementDataBackup'])) {
            $model->enableIncrementDataBackup = $map['EnableIncrementDataBackup'];
        }

        if (isset($map['EnablePitrProtection'])) {
            $model->enablePitrProtection = $map['EnablePitrProtection'];
        }

        if (isset($map['HighFrequencyBackupRetentionPeriod'])) {
            $model->highFrequencyBackupRetentionPeriod = $map['HighFrequencyBackupRetentionPeriod'];
        }

        if (isset($map['HighSpaceUsageProtection'])) {
            $model->highSpaceUsageProtection = $map['HighSpaceUsageProtection'];
        }

        if (isset($map['IncBackupInterval'])) {
            $model->incBackupInterval = $map['IncBackupInterval'];
        }

        if (isset($map['IncrementBackupRetentionPeriod'])) {
            $model->incrementBackupRetentionPeriod = $map['IncrementBackupRetentionPeriod'];
        }

        if (isset($map['LocalLogRetentionHours'])) {
            $model->localLogRetentionHours = $map['LocalLogRetentionHours'];
        }

        if (isset($map['LocalLogRetentionSpace'])) {
            $model->localLogRetentionSpace = $map['LocalLogRetentionSpace'];
        }

        if (isset($map['LogBackupFrequency'])) {
            $model->logBackupFrequency = $map['LogBackupFrequency'];
        }

        if (isset($map['LogBackupLocalRetentionNumber'])) {
            $model->logBackupLocalRetentionNumber = $map['LogBackupLocalRetentionNumber'];
        }

        if (isset($map['LogBackupRetentionPeriod'])) {
            $model->logBackupRetentionPeriod = $map['LogBackupRetentionPeriod'];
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

        if (isset($map['ReleasedKeepPolicy'])) {
            $model->releasedKeepPolicy = $map['ReleasedKeepPolicy'];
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
