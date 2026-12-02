<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models;

use AlibabaCloud\Dara\Model;

class ChangeRecoveryPointRequest extends Model
{
    /**
     * @var string
     */
    public $eipAddressId;

    /**
     * @var int
     */
    public $recoveryCpu;

    /**
     * @var string
     */
    public $recoveryEssdPerformanceLevel;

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
     * @var int
     */
    public $recoveryPointTime;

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
     * @var bool
     */
    public $recoveryUseEssd;

    /**
     * @var bool
     */
    public $recoveryUseSsd;

    /**
     * @var string
     */
    public $securityToken;

    /**
     * @var string
     */
    public $serverId;
    protected $_name = [
        'eipAddressId' => 'EipAddressId',
        'recoveryCpu' => 'RecoveryCpu',
        'recoveryEssdPerformanceLevel' => 'RecoveryEssdPerformanceLevel',
        'recoveryInstanceName' => 'RecoveryInstanceName',
        'recoveryInstanceType' => 'RecoveryInstanceType',
        'recoveryIpAddress' => 'RecoveryIpAddress',
        'recoveryMemory' => 'RecoveryMemory',
        'recoveryNetwork' => 'RecoveryNetwork',
        'recoveryPointId' => 'RecoveryPointId',
        'recoveryPointTime' => 'RecoveryPointTime',
        'recoveryPostScriptContent' => 'RecoveryPostScriptContent',
        'recoveryPostScriptType' => 'RecoveryPostScriptType',
        'recoveryReserveIp' => 'RecoveryReserveIp',
        'recoveryUseDhcp' => 'RecoveryUseDhcp',
        'recoveryUseEssd' => 'RecoveryUseEssd',
        'recoveryUseSsd' => 'RecoveryUseSsd',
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
        if (null !== $this->eipAddressId) {
            $res['EipAddressId'] = $this->eipAddressId;
        }

        if (null !== $this->recoveryCpu) {
            $res['RecoveryCpu'] = $this->recoveryCpu;
        }

        if (null !== $this->recoveryEssdPerformanceLevel) {
            $res['RecoveryEssdPerformanceLevel'] = $this->recoveryEssdPerformanceLevel;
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

        if (null !== $this->recoveryPointTime) {
            $res['RecoveryPointTime'] = $this->recoveryPointTime;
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

        if (null !== $this->recoveryUseEssd) {
            $res['RecoveryUseEssd'] = $this->recoveryUseEssd;
        }

        if (null !== $this->recoveryUseSsd) {
            $res['RecoveryUseSsd'] = $this->recoveryUseSsd;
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
        if (isset($map['EipAddressId'])) {
            $model->eipAddressId = $map['EipAddressId'];
        }

        if (isset($map['RecoveryCpu'])) {
            $model->recoveryCpu = $map['RecoveryCpu'];
        }

        if (isset($map['RecoveryEssdPerformanceLevel'])) {
            $model->recoveryEssdPerformanceLevel = $map['RecoveryEssdPerformanceLevel'];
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

        if (isset($map['RecoveryPointTime'])) {
            $model->recoveryPointTime = $map['RecoveryPointTime'];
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

        if (isset($map['RecoveryUseEssd'])) {
            $model->recoveryUseEssd = $map['RecoveryUseEssd'];
        }

        if (isset($map['RecoveryUseSsd'])) {
            $model->recoveryUseSsd = $map['RecoveryUseSsd'];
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
