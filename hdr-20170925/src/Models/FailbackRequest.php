<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models;

use AlibabaCloud\Dara\Model;

class FailbackRequest extends Model
{
    /**
     * @var int
     */
    public $recoveryCpu;

    /**
     * @var string
     */
    public $recoveryInfrastructureId;

    /**
     * @var string
     */
    public $recoveryInstanceName;

    /**
     * @var string
     */
    public $recoveryInstanceType;

    /**
     * @var string
     */
    public $recoveryIpAddress;

    /**
     * @var int
     */
    public $recoveryMemory;

    /**
     * @var string
     */
    public $recoveryNetwork;

    /**
     * @var string
     */
    public $recoveryPointId;

    /**
     * @var string
     */
    public $recoveryPostScriptContent;

    /**
     * @var string
     */
    public $recoveryPostScriptType;

    /**
     * @var bool
     */
    public $recoveryReserveIp;

    /**
     * @var bool
     */
    public $recoveryUseDhcp;

    /**
     * @var string
     */
    public $securityToken;

    /**
     * @var string
     */
    public $serverId;
    protected $_name = [
        'recoveryCpu' => 'RecoveryCpu',
        'recoveryInfrastructureId' => 'RecoveryInfrastructureId',
        'recoveryInstanceName' => 'RecoveryInstanceName',
        'recoveryInstanceType' => 'RecoveryInstanceType',
        'recoveryIpAddress' => 'RecoveryIpAddress',
        'recoveryMemory' => 'RecoveryMemory',
        'recoveryNetwork' => 'RecoveryNetwork',
        'recoveryPointId' => 'RecoveryPointId',
        'recoveryPostScriptContent' => 'RecoveryPostScriptContent',
        'recoveryPostScriptType' => 'RecoveryPostScriptType',
        'recoveryReserveIp' => 'RecoveryReserveIp',
        'recoveryUseDhcp' => 'RecoveryUseDhcp',
        'securityToken' => 'SecurityToken',
        'serverId' => 'ServerId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->recoveryCpu) {
            $res['RecoveryCpu'] = $this->recoveryCpu;
        }

        if (null !== $this->recoveryInfrastructureId) {
            $res['RecoveryInfrastructureId'] = $this->recoveryInfrastructureId;
        }

        if (null !== $this->recoveryInstanceName) {
            $res['RecoveryInstanceName'] = $this->recoveryInstanceName;
        }

        if (null !== $this->recoveryInstanceType) {
            $res['RecoveryInstanceType'] = $this->recoveryInstanceType;
        }

        if (null !== $this->recoveryIpAddress) {
            $res['RecoveryIpAddress'] = $this->recoveryIpAddress;
        }

        if (null !== $this->recoveryMemory) {
            $res['RecoveryMemory'] = $this->recoveryMemory;
        }

        if (null !== $this->recoveryNetwork) {
            $res['RecoveryNetwork'] = $this->recoveryNetwork;
        }

        if (null !== $this->recoveryPointId) {
            $res['RecoveryPointId'] = $this->recoveryPointId;
        }

        if (null !== $this->recoveryPostScriptContent) {
            $res['RecoveryPostScriptContent'] = $this->recoveryPostScriptContent;
        }

        if (null !== $this->recoveryPostScriptType) {
            $res['RecoveryPostScriptType'] = $this->recoveryPostScriptType;
        }

        if (null !== $this->recoveryReserveIp) {
            $res['RecoveryReserveIp'] = $this->recoveryReserveIp;
        }

        if (null !== $this->recoveryUseDhcp) {
            $res['RecoveryUseDhcp'] = $this->recoveryUseDhcp;
        }

        if (null !== $this->securityToken) {
            $res['SecurityToken'] = $this->securityToken;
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
        if (isset($map['RecoveryCpu'])) {
            $model->recoveryCpu = $map['RecoveryCpu'];
        }

        if (isset($map['RecoveryInfrastructureId'])) {
            $model->recoveryInfrastructureId = $map['RecoveryInfrastructureId'];
        }

        if (isset($map['RecoveryInstanceName'])) {
            $model->recoveryInstanceName = $map['RecoveryInstanceName'];
        }

        if (isset($map['RecoveryInstanceType'])) {
            $model->recoveryInstanceType = $map['RecoveryInstanceType'];
        }

        if (isset($map['RecoveryIpAddress'])) {
            $model->recoveryIpAddress = $map['RecoveryIpAddress'];
        }

        if (isset($map['RecoveryMemory'])) {
            $model->recoveryMemory = $map['RecoveryMemory'];
        }

        if (isset($map['RecoveryNetwork'])) {
            $model->recoveryNetwork = $map['RecoveryNetwork'];
        }

        if (isset($map['RecoveryPointId'])) {
            $model->recoveryPointId = $map['RecoveryPointId'];
        }

        if (isset($map['RecoveryPostScriptContent'])) {
            $model->recoveryPostScriptContent = $map['RecoveryPostScriptContent'];
        }

        if (isset($map['RecoveryPostScriptType'])) {
            $model->recoveryPostScriptType = $map['RecoveryPostScriptType'];
        }

        if (isset($map['RecoveryReserveIp'])) {
            $model->recoveryReserveIp = $map['RecoveryReserveIp'];
        }

        if (isset($map['RecoveryUseDhcp'])) {
            $model->recoveryUseDhcp = $map['RecoveryUseDhcp'];
        }

        if (isset($map['SecurityToken'])) {
            $model->securityToken = $map['SecurityToken'];
        }

        if (isset($map['ServerId'])) {
            $model->serverId = $map['ServerId'];
        }

        return $model;
    }
}
