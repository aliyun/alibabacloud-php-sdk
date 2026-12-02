<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models;

use AlibabaCloud\Dara\Model;

class ReversedEnableReplicationRequest extends Model
{
    /**
     * @var string
     */
    public $appConsistentPointPolicy;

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
    public $replicationComputeResource;

    /**
     * @var string
     */
    public $replicationDatastore;

    /**
     * @var string
     */
    public $replicationDns;

    /**
     * @var string
     */
    public $replicationGateway;

    /**
     * @var string
     */
    public $replicationInfrastructureId;

    /**
     * @var string
     */
    public $replicationIpAddress;

    /**
     * @var string
     */
    public $replicationLocation;

    /**
     * @var string
     */
    public $replicationNetMask;

    /**
     * @var string
     */
    public $replicationNetwork;

    /**
     * @var bool
     */
    public $replicationUseDhcp;

    /**
     * @var bool
     */
    public $replicationUseOriginalInstance;

    /**
     * @var string
     */
    public $securityToken;

    /**
     * @var string
     */
    public $serverId;

    /**
     * @var string
     */
    public $shadowInstanceType;
    protected $_name = [
        'appConsistentPointPolicy' => 'AppConsistentPointPolicy',
        'crashConsistentPointPolicy' => 'CrashConsistentPointPolicy',
        'recoveryNetwork' => 'RecoveryNetwork',
        'replicationComputeResource' => 'ReplicationComputeResource',
        'replicationDatastore' => 'ReplicationDatastore',
        'replicationDns' => 'ReplicationDns',
        'replicationGateway' => 'ReplicationGateway',
        'replicationInfrastructureId' => 'ReplicationInfrastructureId',
        'replicationIpAddress' => 'ReplicationIpAddress',
        'replicationLocation' => 'ReplicationLocation',
        'replicationNetMask' => 'ReplicationNetMask',
        'replicationNetwork' => 'ReplicationNetwork',
        'replicationUseDhcp' => 'ReplicationUseDhcp',
        'replicationUseOriginalInstance' => 'ReplicationUseOriginalInstance',
        'securityToken' => 'SecurityToken',
        'serverId' => 'ServerId',
        'shadowInstanceType' => 'ShadowInstanceType',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->appConsistentPointPolicy) {
            $res['AppConsistentPointPolicy'] = $this->appConsistentPointPolicy;
        }

        if (null !== $this->crashConsistentPointPolicy) {
            $res['CrashConsistentPointPolicy'] = $this->crashConsistentPointPolicy;
        }

        if (null !== $this->recoveryNetwork) {
            $res['RecoveryNetwork'] = $this->recoveryNetwork;
        }

        if (null !== $this->replicationComputeResource) {
            $res['ReplicationComputeResource'] = $this->replicationComputeResource;
        }

        if (null !== $this->replicationDatastore) {
            $res['ReplicationDatastore'] = $this->replicationDatastore;
        }

        if (null !== $this->replicationDns) {
            $res['ReplicationDns'] = $this->replicationDns;
        }

        if (null !== $this->replicationGateway) {
            $res['ReplicationGateway'] = $this->replicationGateway;
        }

        if (null !== $this->replicationInfrastructureId) {
            $res['ReplicationInfrastructureId'] = $this->replicationInfrastructureId;
        }

        if (null !== $this->replicationIpAddress) {
            $res['ReplicationIpAddress'] = $this->replicationIpAddress;
        }

        if (null !== $this->replicationLocation) {
            $res['ReplicationLocation'] = $this->replicationLocation;
        }

        if (null !== $this->replicationNetMask) {
            $res['ReplicationNetMask'] = $this->replicationNetMask;
        }

        if (null !== $this->replicationNetwork) {
            $res['ReplicationNetwork'] = $this->replicationNetwork;
        }

        if (null !== $this->replicationUseDhcp) {
            $res['ReplicationUseDhcp'] = $this->replicationUseDhcp;
        }

        if (null !== $this->replicationUseOriginalInstance) {
            $res['ReplicationUseOriginalInstance'] = $this->replicationUseOriginalInstance;
        }

        if (null !== $this->securityToken) {
            $res['SecurityToken'] = $this->securityToken;
        }

        if (null !== $this->serverId) {
            $res['ServerId'] = $this->serverId;
        }

        if (null !== $this->shadowInstanceType) {
            $res['ShadowInstanceType'] = $this->shadowInstanceType;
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
        if (isset($map['AppConsistentPointPolicy'])) {
            $model->appConsistentPointPolicy = $map['AppConsistentPointPolicy'];
        }

        if (isset($map['CrashConsistentPointPolicy'])) {
            $model->crashConsistentPointPolicy = $map['CrashConsistentPointPolicy'];
        }

        if (isset($map['RecoveryNetwork'])) {
            $model->recoveryNetwork = $map['RecoveryNetwork'];
        }

        if (isset($map['ReplicationComputeResource'])) {
            $model->replicationComputeResource = $map['ReplicationComputeResource'];
        }

        if (isset($map['ReplicationDatastore'])) {
            $model->replicationDatastore = $map['ReplicationDatastore'];
        }

        if (isset($map['ReplicationDns'])) {
            $model->replicationDns = $map['ReplicationDns'];
        }

        if (isset($map['ReplicationGateway'])) {
            $model->replicationGateway = $map['ReplicationGateway'];
        }

        if (isset($map['ReplicationInfrastructureId'])) {
            $model->replicationInfrastructureId = $map['ReplicationInfrastructureId'];
        }

        if (isset($map['ReplicationIpAddress'])) {
            $model->replicationIpAddress = $map['ReplicationIpAddress'];
        }

        if (isset($map['ReplicationLocation'])) {
            $model->replicationLocation = $map['ReplicationLocation'];
        }

        if (isset($map['ReplicationNetMask'])) {
            $model->replicationNetMask = $map['ReplicationNetMask'];
        }

        if (isset($map['ReplicationNetwork'])) {
            $model->replicationNetwork = $map['ReplicationNetwork'];
        }

        if (isset($map['ReplicationUseDhcp'])) {
            $model->replicationUseDhcp = $map['ReplicationUseDhcp'];
        }

        if (isset($map['ReplicationUseOriginalInstance'])) {
            $model->replicationUseOriginalInstance = $map['ReplicationUseOriginalInstance'];
        }

        if (isset($map['SecurityToken'])) {
            $model->securityToken = $map['SecurityToken'];
        }

        if (isset($map['ServerId'])) {
            $model->serverId = $map['ServerId'];
        }

        if (isset($map['ShadowInstanceType'])) {
            $model->shadowInstanceType = $map['ShadowInstanceType'];
        }

        return $model;
    }
}
