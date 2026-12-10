<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Rds\V20140815\Models;

use AlibabaCloud\Dara\Model;

class ModifyIntelligentAuditResponseBody extends Model
{
    /**
     * @var int
     */
    public $auditRetentionDays;

    /**
     * @var string
     */
    public $auditStatus;

    /**
     * @var string
     */
    public $DBInstanceName;

    /**
     * @var bool
     */
    public $keepOldAudit;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var int
     */
    public $taskId;
    protected $_name = [
        'auditRetentionDays' => 'AuditRetentionDays',
        'auditStatus' => 'AuditStatus',
        'DBInstanceName' => 'DBInstanceName',
        'keepOldAudit' => 'KeepOldAudit',
        'requestId' => 'RequestId',
        'taskId' => 'TaskId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->auditRetentionDays) {
            $res['AuditRetentionDays'] = $this->auditRetentionDays;
        }

        if (null !== $this->auditStatus) {
            $res['AuditStatus'] = $this->auditStatus;
        }

        if (null !== $this->DBInstanceName) {
            $res['DBInstanceName'] = $this->DBInstanceName;
        }

        if (null !== $this->keepOldAudit) {
            $res['KeepOldAudit'] = $this->keepOldAudit;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->taskId) {
            $res['TaskId'] = $this->taskId;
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
        if (isset($map['AuditRetentionDays'])) {
            $model->auditRetentionDays = $map['AuditRetentionDays'];
        }

        if (isset($map['AuditStatus'])) {
            $model->auditStatus = $map['AuditStatus'];
        }

        if (isset($map['DBInstanceName'])) {
            $model->DBInstanceName = $map['DBInstanceName'];
        }

        if (isset($map['KeepOldAudit'])) {
            $model->keepOldAudit = $map['KeepOldAudit'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['TaskId'])) {
            $model->taskId = $map['TaskId'];
        }

        return $model;
    }
}
