<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeRecoveryPointsResponseBody\recoveryPoints;

use AlibabaCloud\Dara\Model;

class recoveryPoint extends Model
{
    /**
     * @var bool
     */
    public $applicationConsistent;

    /**
     * @var string
     */
    public $disableReason;

    /**
     * @var bool
     */
    public $disabled;

    /**
     * @var string
     */
    public $recoveryPointId;

    /**
     * @var int
     */
    public $recoveryPointTime;

    /**
     * @var bool
     */
    public $used;
    protected $_name = [
        'applicationConsistent' => 'ApplicationConsistent',
        'disableReason' => 'DisableReason',
        'disabled' => 'Disabled',
        'recoveryPointId' => 'RecoveryPointId',
        'recoveryPointTime' => 'RecoveryPointTime',
        'used' => 'Used',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->applicationConsistent) {
            $res['ApplicationConsistent'] = $this->applicationConsistent;
        }

        if (null !== $this->disableReason) {
            $res['DisableReason'] = $this->disableReason;
        }

        if (null !== $this->disabled) {
            $res['Disabled'] = $this->disabled;
        }

        if (null !== $this->recoveryPointId) {
            $res['RecoveryPointId'] = $this->recoveryPointId;
        }

        if (null !== $this->recoveryPointTime) {
            $res['RecoveryPointTime'] = $this->recoveryPointTime;
        }

        if (null !== $this->used) {
            $res['Used'] = $this->used;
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
        if (isset($map['ApplicationConsistent'])) {
            $model->applicationConsistent = $map['ApplicationConsistent'];
        }

        if (isset($map['DisableReason'])) {
            $model->disableReason = $map['DisableReason'];
        }

        if (isset($map['Disabled'])) {
            $model->disabled = $map['Disabled'];
        }

        if (isset($map['RecoveryPointId'])) {
            $model->recoveryPointId = $map['RecoveryPointId'];
        }

        if (isset($map['RecoveryPointTime'])) {
            $model->recoveryPointTime = $map['RecoveryPointTime'];
        }

        if (isset($map['Used'])) {
            $model->used = $map['Used'];
        }

        return $model;
    }
}
