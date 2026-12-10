<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Rds\V20140815\Models;

use AlibabaCloud\Dara\Model;

class ModifyIntelligentAuditRequest extends Model
{
    /**
     * @var int
     */
    public $auditRetentionDays;

    /**
     * @var string
     */
    public $auditSwitch;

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
    public $regionId;
    protected $_name = [
        'auditRetentionDays' => 'AuditRetentionDays',
        'auditSwitch' => 'AuditSwitch',
        'DBInstanceName' => 'DBInstanceName',
        'keepOldAudit' => 'KeepOldAudit',
        'regionId' => 'RegionId',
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

        if (null !== $this->auditSwitch) {
            $res['AuditSwitch'] = $this->auditSwitch;
        }

        if (null !== $this->DBInstanceName) {
            $res['DBInstanceName'] = $this->DBInstanceName;
        }

        if (null !== $this->keepOldAudit) {
            $res['KeepOldAudit'] = $this->keepOldAudit;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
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

        if (isset($map['AuditSwitch'])) {
            $model->auditSwitch = $map['AuditSwitch'];
        }

        if (isset($map['DBInstanceName'])) {
            $model->DBInstanceName = $map['DBInstanceName'];
        }

        if (isset($map['KeepOldAudit'])) {
            $model->keepOldAudit = $map['KeepOldAudit'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        return $model;
    }
}
