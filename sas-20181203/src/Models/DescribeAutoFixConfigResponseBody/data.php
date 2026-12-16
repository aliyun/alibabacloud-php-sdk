<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models\DescribeAutoFixConfigResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sas\V20181203\Models\DescribeAutoFixConfigResponseBody\data\rules;

class data extends Model
{
    /**
     * @var int
     */
    public $allRule;

    /**
     * @var int
     */
    public $allUuid;

    /**
     * @var string
     */
    public $configId;

    /**
     * @var int
     */
    public $enable;

    /**
     * @var int
     */
    public $fixInterval;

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
     * @var rules[]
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

    /**
     * @var string[]
     */
    public $uuids;
    protected $_name = [
        'allRule' => 'AllRule',
        'allUuid' => 'AllUuid',
        'configId' => 'ConfigId',
        'enable' => 'Enable',
        'fixInterval' => 'FixInterval',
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
        'uuids' => 'Uuids',
    ];

    public function validate()
    {
        if (\is_array($this->rules)) {
            Model::validateArray($this->rules);
        }
        if (\is_array($this->uuids)) {
            Model::validateArray($this->uuids);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->allRule) {
            $res['AllRule'] = $this->allRule;
        }

        if (null !== $this->allUuid) {
            $res['AllUuid'] = $this->allUuid;
        }

        if (null !== $this->configId) {
            $res['ConfigId'] = $this->configId;
        }

        if (null !== $this->enable) {
            $res['Enable'] = $this->enable;
        }

        if (null !== $this->fixInterval) {
            $res['FixInterval'] = $this->fixInterval;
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
            if (\is_array($this->rules)) {
                $res['Rules'] = [];
                $n1 = 0;
                foreach ($this->rules as $item1) {
                    $res['Rules'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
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

        if (null !== $this->uuids) {
            if (\is_array($this->uuids)) {
                $res['Uuids'] = [];
                $n1 = 0;
                foreach ($this->uuids as $item1) {
                    $res['Uuids'][$n1] = $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['AllRule'])) {
            $model->allRule = $map['AllRule'];
        }

        if (isset($map['AllUuid'])) {
            $model->allUuid = $map['AllUuid'];
        }

        if (isset($map['ConfigId'])) {
            $model->configId = $map['ConfigId'];
        }

        if (isset($map['Enable'])) {
            $model->enable = $map['Enable'];
        }

        if (isset($map['FixInterval'])) {
            $model->fixInterval = $map['FixInterval'];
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
            if (!empty($map['Rules'])) {
                $model->rules = [];
                $n1 = 0;
                foreach ($map['Rules'] as $item1) {
                    $model->rules[$n1] = rules::fromMap($item1);
                    ++$n1;
                }
            }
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

        if (isset($map['Uuids'])) {
            if (!empty($map['Uuids'])) {
                $model->uuids = [];
                $n1 = 0;
                foreach ($map['Uuids'] as $item1) {
                    $model->uuids[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
