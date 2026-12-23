<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models;

use AlibabaCloud\Dara\Model;

class AddPrivateRegistryRequest extends Model
{
    /**
     * @var string
     */
    public $domainName;

    /**
     * @var string
     */
    public $extraParam;

    /**
     * @var int
     */
    public $netType;

    /**
     * @var string
     */
    public $password;

    /**
     * @var int
     */
    public $port;

    /**
     * @var int
     */
    public $protocolType;

    /**
     * @var string
     */
    public $registryHostIp;

    /**
     * @var string
     */
    public $registryRegionId;

    /**
     * @var string
     */
    public $registryType;

    /**
     * @var string
     */
    public $registryVersion;

    /**
     * @var int
     */
    public $resourceDirectoryAccountId;

    /**
     * @var int
     */
    public $transPerHour;

    /**
     * @var string
     */
    public $userName;

    /**
     * @var string
     */
    public $vpcId;
    protected $_name = [
        'domainName' => 'DomainName',
        'extraParam' => 'ExtraParam',
        'netType' => 'NetType',
        'password' => 'Password',
        'port' => 'Port',
        'protocolType' => 'ProtocolType',
        'registryHostIp' => 'RegistryHostIp',
        'registryRegionId' => 'RegistryRegionId',
        'registryType' => 'RegistryType',
        'registryVersion' => 'RegistryVersion',
        'resourceDirectoryAccountId' => 'ResourceDirectoryAccountId',
        'transPerHour' => 'TransPerHour',
        'userName' => 'UserName',
        'vpcId' => 'VpcId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->domainName) {
            $res['DomainName'] = $this->domainName;
        }

        if (null !== $this->extraParam) {
            $res['ExtraParam'] = $this->extraParam;
        }

        if (null !== $this->netType) {
            $res['NetType'] = $this->netType;
        }

        if (null !== $this->password) {
            $res['Password'] = $this->password;
        }

        if (null !== $this->port) {
            $res['Port'] = $this->port;
        }

        if (null !== $this->protocolType) {
            $res['ProtocolType'] = $this->protocolType;
        }

        if (null !== $this->registryHostIp) {
            $res['RegistryHostIp'] = $this->registryHostIp;
        }

        if (null !== $this->registryRegionId) {
            $res['RegistryRegionId'] = $this->registryRegionId;
        }

        if (null !== $this->registryType) {
            $res['RegistryType'] = $this->registryType;
        }

        if (null !== $this->registryVersion) {
            $res['RegistryVersion'] = $this->registryVersion;
        }

        if (null !== $this->resourceDirectoryAccountId) {
            $res['ResourceDirectoryAccountId'] = $this->resourceDirectoryAccountId;
        }

        if (null !== $this->transPerHour) {
            $res['TransPerHour'] = $this->transPerHour;
        }

        if (null !== $this->userName) {
            $res['UserName'] = $this->userName;
        }

        if (null !== $this->vpcId) {
            $res['VpcId'] = $this->vpcId;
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
        if (isset($map['DomainName'])) {
            $model->domainName = $map['DomainName'];
        }

        if (isset($map['ExtraParam'])) {
            $model->extraParam = $map['ExtraParam'];
        }

        if (isset($map['NetType'])) {
            $model->netType = $map['NetType'];
        }

        if (isset($map['Password'])) {
            $model->password = $map['Password'];
        }

        if (isset($map['Port'])) {
            $model->port = $map['Port'];
        }

        if (isset($map['ProtocolType'])) {
            $model->protocolType = $map['ProtocolType'];
        }

        if (isset($map['RegistryHostIp'])) {
            $model->registryHostIp = $map['RegistryHostIp'];
        }

        if (isset($map['RegistryRegionId'])) {
            $model->registryRegionId = $map['RegistryRegionId'];
        }

        if (isset($map['RegistryType'])) {
            $model->registryType = $map['RegistryType'];
        }

        if (isset($map['RegistryVersion'])) {
            $model->registryVersion = $map['RegistryVersion'];
        }

        if (isset($map['ResourceDirectoryAccountId'])) {
            $model->resourceDirectoryAccountId = $map['ResourceDirectoryAccountId'];
        }

        if (isset($map['TransPerHour'])) {
            $model->transPerHour = $map['TransPerHour'];
        }

        if (isset($map['UserName'])) {
            $model->userName = $map['UserName'];
        }

        if (isset($map['VpcId'])) {
            $model->vpcId = $map['VpcId'];
        }

        return $model;
    }
}
