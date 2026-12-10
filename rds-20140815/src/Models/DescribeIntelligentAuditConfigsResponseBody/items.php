<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Rds\V20140815\Models\DescribeIntelligentAuditConfigsResponseBody;

use AlibabaCloud\Dara\Model;

class items extends Model
{
    /**
     * @var bool
     */
    public $auditEnabled;

    /**
     * @var int
     */
    public $auditRetentionDays;

    /**
     * @var string
     */
    public $auditStatus;

    /**
     * @var int
     */
    public $configUpdatedAt;

    /**
     * @var string
     */
    public $DBInstanceName;

    /**
     * @var string
     */
    public $deliveryMode;

    /**
     * @var string
     */
    public $engine;

    /**
     * @var string
     */
    public $errorCode;

    /**
     * @var string
     */
    public $errorMessage;

    /**
     * @var bool
     */
    public $keepOldAudit;

    /**
     * @var int
     */
    public $lastTaskId;

    /**
     * @var string
     */
    public $pendingReason;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var bool
     */
    public $retentionCleanupEnabled;
    protected $_name = [
        'auditEnabled' => 'AuditEnabled',
        'auditRetentionDays' => 'AuditRetentionDays',
        'auditStatus' => 'AuditStatus',
        'configUpdatedAt' => 'ConfigUpdatedAt',
        'DBInstanceName' => 'DBInstanceName',
        'deliveryMode' => 'DeliveryMode',
        'engine' => 'Engine',
        'errorCode' => 'ErrorCode',
        'errorMessage' => 'ErrorMessage',
        'keepOldAudit' => 'KeepOldAudit',
        'lastTaskId' => 'LastTaskId',
        'pendingReason' => 'PendingReason',
        'regionId' => 'RegionId',
        'retentionCleanupEnabled' => 'RetentionCleanupEnabled',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->auditEnabled) {
            $res['AuditEnabled'] = $this->auditEnabled;
        }

        if (null !== $this->auditRetentionDays) {
            $res['AuditRetentionDays'] = $this->auditRetentionDays;
        }

        if (null !== $this->auditStatus) {
            $res['AuditStatus'] = $this->auditStatus;
        }

        if (null !== $this->configUpdatedAt) {
            $res['ConfigUpdatedAt'] = $this->configUpdatedAt;
        }

        if (null !== $this->DBInstanceName) {
            $res['DBInstanceName'] = $this->DBInstanceName;
        }

        if (null !== $this->deliveryMode) {
            $res['DeliveryMode'] = $this->deliveryMode;
        }

        if (null !== $this->engine) {
            $res['Engine'] = $this->engine;
        }

        if (null !== $this->errorCode) {
            $res['ErrorCode'] = $this->errorCode;
        }

        if (null !== $this->errorMessage) {
            $res['ErrorMessage'] = $this->errorMessage;
        }

        if (null !== $this->keepOldAudit) {
            $res['KeepOldAudit'] = $this->keepOldAudit;
        }

        if (null !== $this->lastTaskId) {
            $res['LastTaskId'] = $this->lastTaskId;
        }

        if (null !== $this->pendingReason) {
            $res['PendingReason'] = $this->pendingReason;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->retentionCleanupEnabled) {
            $res['RetentionCleanupEnabled'] = $this->retentionCleanupEnabled;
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
        if (isset($map['AuditEnabled'])) {
            $model->auditEnabled = $map['AuditEnabled'];
        }

        if (isset($map['AuditRetentionDays'])) {
            $model->auditRetentionDays = $map['AuditRetentionDays'];
        }

        if (isset($map['AuditStatus'])) {
            $model->auditStatus = $map['AuditStatus'];
        }

        if (isset($map['ConfigUpdatedAt'])) {
            $model->configUpdatedAt = $map['ConfigUpdatedAt'];
        }

        if (isset($map['DBInstanceName'])) {
            $model->DBInstanceName = $map['DBInstanceName'];
        }

        if (isset($map['DeliveryMode'])) {
            $model->deliveryMode = $map['DeliveryMode'];
        }

        if (isset($map['Engine'])) {
            $model->engine = $map['Engine'];
        }

        if (isset($map['ErrorCode'])) {
            $model->errorCode = $map['ErrorCode'];
        }

        if (isset($map['ErrorMessage'])) {
            $model->errorMessage = $map['ErrorMessage'];
        }

        if (isset($map['KeepOldAudit'])) {
            $model->keepOldAudit = $map['KeepOldAudit'];
        }

        if (isset($map['LastTaskId'])) {
            $model->lastTaskId = $map['LastTaskId'];
        }

        if (isset($map['PendingReason'])) {
            $model->pendingReason = $map['PendingReason'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['RetentionCleanupEnabled'])) {
            $model->retentionCleanupEnabled = $map['RetentionCleanupEnabled'];
        }

        return $model;
    }
}
