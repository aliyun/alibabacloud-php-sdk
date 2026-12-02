<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models;

use AlibabaCloud\Dara\Model;

class ReversedRegisterServerRequest extends Model
{
    /**
     * @var string
     */
    public $agentVersion;

    /**
     * @var string
     */
    public $bootMode;

    /**
     * @var int
     */
    public $cpu;

    /**
     * @var string
     */
    public $disks;

    /**
     * @var string
     */
    public $gatewayId;

    /**
     * @var string
     */
    public $hostname;

    /**
     * @var string
     */
    public $ipAddress;

    /**
     * @var int
     */
    public $memory;

    /**
     * @var string
     */
    public $osDetail;

    /**
     * @var string
     */
    public $osType;

    /**
     * @var string
     */
    public $securityToken;

    /**
     * @var string
     */
    public $serverId;

    /**
     * @var int
     */
    public $userUid;

    /**
     * @var string
     */
    public $volumes;
    protected $_name = [
        'agentVersion' => 'AgentVersion',
        'bootMode' => 'BootMode',
        'cpu' => 'Cpu',
        'disks' => 'Disks',
        'gatewayId' => 'GatewayId',
        'hostname' => 'Hostname',
        'ipAddress' => 'IpAddress',
        'memory' => 'Memory',
        'osDetail' => 'OsDetail',
        'osType' => 'OsType',
        'securityToken' => 'SecurityToken',
        'serverId' => 'ServerId',
        'userUid' => 'UserUid',
        'volumes' => 'Volumes',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->agentVersion) {
            $res['AgentVersion'] = $this->agentVersion;
        }

        if (null !== $this->bootMode) {
            $res['BootMode'] = $this->bootMode;
        }

        if (null !== $this->cpu) {
            $res['Cpu'] = $this->cpu;
        }

        if (null !== $this->disks) {
            $res['Disks'] = $this->disks;
        }

        if (null !== $this->gatewayId) {
            $res['GatewayId'] = $this->gatewayId;
        }

        if (null !== $this->hostname) {
            $res['Hostname'] = $this->hostname;
        }

        if (null !== $this->ipAddress) {
            $res['IpAddress'] = $this->ipAddress;
        }

        if (null !== $this->memory) {
            $res['Memory'] = $this->memory;
        }

        if (null !== $this->osDetail) {
            $res['OsDetail'] = $this->osDetail;
        }

        if (null !== $this->osType) {
            $res['OsType'] = $this->osType;
        }

        if (null !== $this->securityToken) {
            $res['SecurityToken'] = $this->securityToken;
        }

        if (null !== $this->serverId) {
            $res['ServerId'] = $this->serverId;
        }

        if (null !== $this->userUid) {
            $res['UserUid'] = $this->userUid;
        }

        if (null !== $this->volumes) {
            $res['Volumes'] = $this->volumes;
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
        if (isset($map['AgentVersion'])) {
            $model->agentVersion = $map['AgentVersion'];
        }

        if (isset($map['BootMode'])) {
            $model->bootMode = $map['BootMode'];
        }

        if (isset($map['Cpu'])) {
            $model->cpu = $map['Cpu'];
        }

        if (isset($map['Disks'])) {
            $model->disks = $map['Disks'];
        }

        if (isset($map['GatewayId'])) {
            $model->gatewayId = $map['GatewayId'];
        }

        if (isset($map['Hostname'])) {
            $model->hostname = $map['Hostname'];
        }

        if (isset($map['IpAddress'])) {
            $model->ipAddress = $map['IpAddress'];
        }

        if (isset($map['Memory'])) {
            $model->memory = $map['Memory'];
        }

        if (isset($map['OsDetail'])) {
            $model->osDetail = $map['OsDetail'];
        }

        if (isset($map['OsType'])) {
            $model->osType = $map['OsType'];
        }

        if (isset($map['SecurityToken'])) {
            $model->securityToken = $map['SecurityToken'];
        }

        if (isset($map['ServerId'])) {
            $model->serverId = $map['ServerId'];
        }

        if (isset($map['UserUid'])) {
            $model->userUid = $map['UserUid'];
        }

        if (isset($map['Volumes'])) {
            $model->volumes = $map['Volumes'];
        }

        return $model;
    }
}
