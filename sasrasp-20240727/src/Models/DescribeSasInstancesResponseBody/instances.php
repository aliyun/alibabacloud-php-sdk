<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\SasRasp\V20240727\Models\DescribeSasInstancesResponseBody;

use AlibabaCloud\Dara\Model;

class instances extends Model
{
    /**
     * @var string
     */
    public $accessMethod;

    /**
     * @var string
     */
    public $agentVersion;

    /**
     * @var string
     */
    public $applicationId;

    /**
     * @var string
     */
    public $applicationName;

    /**
     * @var bool
     */
    public $circuitSwitch;

    /**
     * @var string
     */
    public $hostId;

    /**
     * @var string
     */
    public $hostname;

    /**
     * @var string
     */
    public $ip;

    /**
     * @var string
     */
    public $language;

    /**
     * @var string
     */
    public $languageVersion;

    /**
     * @var string
     */
    public $osName;

    /**
     * @var string
     */
    public $osVersion;

    /**
     * @var string
     */
    public $pid;

    /**
     * @var string
     */
    public $raspType;

    /**
     * @var int
     */
    public $saleValidity;

    /**
     * @var string
     */
    public $state;
    protected $_name = [
        'accessMethod' => 'AccessMethod',
        'agentVersion' => 'AgentVersion',
        'applicationId' => 'ApplicationId',
        'applicationName' => 'ApplicationName',
        'circuitSwitch' => 'CircuitSwitch',
        'hostId' => 'HostId',
        'hostname' => 'Hostname',
        'ip' => 'Ip',
        'language' => 'Language',
        'languageVersion' => 'LanguageVersion',
        'osName' => 'OsName',
        'osVersion' => 'OsVersion',
        'pid' => 'Pid',
        'raspType' => 'RaspType',
        'saleValidity' => 'SaleValidity',
        'state' => 'State',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->accessMethod) {
            $res['AccessMethod'] = $this->accessMethod;
        }

        if (null !== $this->agentVersion) {
            $res['AgentVersion'] = $this->agentVersion;
        }

        if (null !== $this->applicationId) {
            $res['ApplicationId'] = $this->applicationId;
        }

        if (null !== $this->applicationName) {
            $res['ApplicationName'] = $this->applicationName;
        }

        if (null !== $this->circuitSwitch) {
            $res['CircuitSwitch'] = $this->circuitSwitch;
        }

        if (null !== $this->hostId) {
            $res['HostId'] = $this->hostId;
        }

        if (null !== $this->hostname) {
            $res['Hostname'] = $this->hostname;
        }

        if (null !== $this->ip) {
            $res['Ip'] = $this->ip;
        }

        if (null !== $this->language) {
            $res['Language'] = $this->language;
        }

        if (null !== $this->languageVersion) {
            $res['LanguageVersion'] = $this->languageVersion;
        }

        if (null !== $this->osName) {
            $res['OsName'] = $this->osName;
        }

        if (null !== $this->osVersion) {
            $res['OsVersion'] = $this->osVersion;
        }

        if (null !== $this->pid) {
            $res['Pid'] = $this->pid;
        }

        if (null !== $this->raspType) {
            $res['RaspType'] = $this->raspType;
        }

        if (null !== $this->saleValidity) {
            $res['SaleValidity'] = $this->saleValidity;
        }

        if (null !== $this->state) {
            $res['State'] = $this->state;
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
        if (isset($map['AccessMethod'])) {
            $model->accessMethod = $map['AccessMethod'];
        }

        if (isset($map['AgentVersion'])) {
            $model->agentVersion = $map['AgentVersion'];
        }

        if (isset($map['ApplicationId'])) {
            $model->applicationId = $map['ApplicationId'];
        }

        if (isset($map['ApplicationName'])) {
            $model->applicationName = $map['ApplicationName'];
        }

        if (isset($map['CircuitSwitch'])) {
            $model->circuitSwitch = $map['CircuitSwitch'];
        }

        if (isset($map['HostId'])) {
            $model->hostId = $map['HostId'];
        }

        if (isset($map['Hostname'])) {
            $model->hostname = $map['Hostname'];
        }

        if (isset($map['Ip'])) {
            $model->ip = $map['Ip'];
        }

        if (isset($map['Language'])) {
            $model->language = $map['Language'];
        }

        if (isset($map['LanguageVersion'])) {
            $model->languageVersion = $map['LanguageVersion'];
        }

        if (isset($map['OsName'])) {
            $model->osName = $map['OsName'];
        }

        if (isset($map['OsVersion'])) {
            $model->osVersion = $map['OsVersion'];
        }

        if (isset($map['Pid'])) {
            $model->pid = $map['Pid'];
        }

        if (isset($map['RaspType'])) {
            $model->raspType = $map['RaspType'];
        }

        if (isset($map['SaleValidity'])) {
            $model->saleValidity = $map['SaleValidity'];
        }

        if (isset($map['State'])) {
            $model->state = $map['State'];
        }

        return $model;
    }
}
