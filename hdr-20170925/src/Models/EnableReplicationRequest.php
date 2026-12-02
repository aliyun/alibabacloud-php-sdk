<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models;

use AlibabaCloud\Dara\Model;

class EnableReplicationRequest extends Model
{
    /**
     * @var string
     */
    public $crashConsistentPointPolicy;

    /**
     * @var string
     */
    public $recoveryNetwork;

    /**
     * @var string
     */
    public $replicationNetwork;

    /**
     * @var bool
     */
    public $replicationUseEssd;

    /**
     * @var bool
     */
    public $replicationUseSsd;

    /**
     * @var string
     */
    public $serverId;
    protected $_name = [
        'crashConsistentPointPolicy' => 'CrashConsistentPointPolicy',
        'recoveryNetwork' => 'RecoveryNetwork',
        'replicationNetwork' => 'ReplicationNetwork',
        'replicationUseEssd' => 'ReplicationUseEssd',
        'replicationUseSsd' => 'ReplicationUseSsd',
        'serverId' => 'ServerId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->crashConsistentPointPolicy) {
            $res['CrashConsistentPointPolicy'] = $this->crashConsistentPointPolicy;
        }

        if (null !== $this->recoveryNetwork) {
            $res['RecoveryNetwork'] = $this->recoveryNetwork;
        }

        if (null !== $this->replicationNetwork) {
            $res['ReplicationNetwork'] = $this->replicationNetwork;
        }

        if (null !== $this->replicationUseEssd) {
            $res['ReplicationUseEssd'] = $this->replicationUseEssd;
        }

        if (null !== $this->replicationUseSsd) {
            $res['ReplicationUseSsd'] = $this->replicationUseSsd;
        }

        if (null !== $this->serverId) {
            $res['ServerId'] = $this->serverId;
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
        if (isset($map['CrashConsistentPointPolicy'])) {
            $model->crashConsistentPointPolicy = $map['CrashConsistentPointPolicy'];
        }

        if (isset($map['RecoveryNetwork'])) {
            $model->recoveryNetwork = $map['RecoveryNetwork'];
        }

        if (isset($map['ReplicationNetwork'])) {
            $model->replicationNetwork = $map['ReplicationNetwork'];
        }

        if (isset($map['ReplicationUseEssd'])) {
            $model->replicationUseEssd = $map['ReplicationUseEssd'];
        }

        if (isset($map['ReplicationUseSsd'])) {
            $model->replicationUseSsd = $map['ReplicationUseSsd'];
        }

        if (isset($map['ServerId'])) {
            $model->serverId = $map['ServerId'];
        }

        return $model;
    }
}
