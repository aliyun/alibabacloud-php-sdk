<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models;

use AlibabaCloud\Dara\Model;

class AddOrUpdateAutoFixConfigRequest extends Model
{
    /**
     * @var int
     */
    public $allUuid;

    /**
     * @var string
     */
    public $clientToken;

    /**
     * @var string
     */
    public $configId;

    /**
     * @var int
     */
    public $enable;

    /**
     * @var string
     */
    public $necessity;

    /**
     * @var int
     */
    public $needSnapshot;

    /**
     * @var string
     */
    public $periodUnit;

    /**
     * @var string
     */
    public $rules;

    /**
     * @var string
     */
    public $snapshotName;

    /**
     * @var int
     */
    public $snapshotTime;

    /**
     * @var int
     */
    public $startTime;

    /**
     * @var int
     */
    public $targetEndTime;

    /**
     * @var int
     */
    public $targetStartTime;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'allUuid' => 'AllUuid',
        'clientToken' => 'ClientToken',
        'configId' => 'ConfigId',
        'enable' => 'Enable',
        'necessity' => 'Necessity',
        'needSnapshot' => 'NeedSnapshot',
        'periodUnit' => 'PeriodUnit',
        'rules' => 'Rules',
        'snapshotName' => 'SnapshotName',
        'snapshotTime' => 'SnapshotTime',
        'startTime' => 'StartTime',
        'targetEndTime' => 'TargetEndTime',
        'targetStartTime' => 'TargetStartTime',
        'type' => 'Type',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->allUuid) {
            $res['AllUuid'] = $this->allUuid;
        }

        if (null !== $this->clientToken) {
            $res['ClientToken'] = $this->clientToken;
        }

        if (null !== $this->configId) {
            $res['ConfigId'] = $this->configId;
        }

        if (null !== $this->enable) {
            $res['Enable'] = $this->enable;
        }

        if (null !== $this->necessity) {
            $res['Necessity'] = $this->necessity;
        }

        if (null !== $this->needSnapshot) {
            $res['NeedSnapshot'] = $this->needSnapshot;
        }

        if (null !== $this->periodUnit) {
            $res['PeriodUnit'] = $this->periodUnit;
        }

        if (null !== $this->rules) {
            $res['Rules'] = $this->rules;
        }

        if (null !== $this->snapshotName) {
            $res['SnapshotName'] = $this->snapshotName;
        }

        if (null !== $this->snapshotTime) {
            $res['SnapshotTime'] = $this->snapshotTime;
        }

        if (null !== $this->startTime) {
            $res['StartTime'] = $this->startTime;
        }

        if (null !== $this->targetEndTime) {
            $res['TargetEndTime'] = $this->targetEndTime;
        }

        if (null !== $this->targetStartTime) {
            $res['TargetStartTime'] = $this->targetStartTime;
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
        if (isset($map['AllUuid'])) {
            $model->allUuid = $map['AllUuid'];
        }

        if (isset($map['ClientToken'])) {
            $model->clientToken = $map['ClientToken'];
        }

        if (isset($map['ConfigId'])) {
            $model->configId = $map['ConfigId'];
        }

        if (isset($map['Enable'])) {
            $model->enable = $map['Enable'];
        }

        if (isset($map['Necessity'])) {
            $model->necessity = $map['Necessity'];
        }

        if (isset($map['NeedSnapshot'])) {
            $model->needSnapshot = $map['NeedSnapshot'];
        }

        if (isset($map['PeriodUnit'])) {
            $model->periodUnit = $map['PeriodUnit'];
        }

        if (isset($map['Rules'])) {
            $model->rules = $map['Rules'];
        }

        if (isset($map['SnapshotName'])) {
            $model->snapshotName = $map['SnapshotName'];
        }

        if (isset($map['SnapshotTime'])) {
            $model->snapshotTime = $map['SnapshotTime'];
        }

        if (isset($map['StartTime'])) {
            $model->startTime = $map['StartTime'];
        }

        if (isset($map['TargetEndTime'])) {
            $model->targetEndTime = $map['TargetEndTime'];
        }

        if (isset($map['TargetStartTime'])) {
            $model->targetStartTime = $map['TargetStartTime'];
        }

        if (isset($map['Type'])) {
            $model->type = $map['Type'];
        }

        return $model;
    }
}
