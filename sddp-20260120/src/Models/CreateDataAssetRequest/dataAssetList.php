<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sddp\V20260120\Models\CreateDataAssetRequest;

use AlibabaCloud\Dara\Model;

class dataAssetList extends Model
{
    /**
     * @var string
     */
    public $auditStatus;

    /**
     * @var string
     */
    public $configRiskStatus;

    /**
     * @var string
     */
    public $dbNames;

    /**
     * @var string
     */
    public $ddrStatus;

    /**
     * @var string
     */
    public $engineType;

    /**
     * @var string
     */
    public $identifyStatus;

    /**
     * @var bool
     */
    public $incrementDbAutoAuth;

    /**
     * @var string
     */
    public $instanceId;

    /**
     * @var bool
     */
    public $instantlyScan;

    /**
     * @var string
     */
    public $password;

    /**
     * @var int
     */
    public $port;

    /**
     * @var string
     */
    public $productCode;

    /**
     * @var int
     */
    public $productId;

    /**
     * @var string
     */
    public $userName;
    protected $_name = [
        'auditStatus' => 'AuditStatus',
        'configRiskStatus' => 'ConfigRiskStatus',
        'dbNames' => 'DbNames',
        'ddrStatus' => 'DdrStatus',
        'engineType' => 'EngineType',
        'identifyStatus' => 'IdentifyStatus',
        'incrementDbAutoAuth' => 'IncrementDbAutoAuth',
        'instanceId' => 'InstanceId',
        'instantlyScan' => 'InstantlyScan',
        'password' => 'Password',
        'port' => 'Port',
        'productCode' => 'ProductCode',
        'productId' => 'ProductId',
        'userName' => 'UserName',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->auditStatus) {
            $res['AuditStatus'] = $this->auditStatus;
        }

        if (null !== $this->configRiskStatus) {
            $res['ConfigRiskStatus'] = $this->configRiskStatus;
        }

        if (null !== $this->dbNames) {
            $res['DbNames'] = $this->dbNames;
        }

        if (null !== $this->ddrStatus) {
            $res['DdrStatus'] = $this->ddrStatus;
        }

        if (null !== $this->engineType) {
            $res['EngineType'] = $this->engineType;
        }

        if (null !== $this->identifyStatus) {
            $res['IdentifyStatus'] = $this->identifyStatus;
        }

        if (null !== $this->incrementDbAutoAuth) {
            $res['IncrementDbAutoAuth'] = $this->incrementDbAutoAuth;
        }

        if (null !== $this->instanceId) {
            $res['InstanceId'] = $this->instanceId;
        }

        if (null !== $this->instantlyScan) {
            $res['InstantlyScan'] = $this->instantlyScan;
        }

        if (null !== $this->password) {
            $res['Password'] = $this->password;
        }

        if (null !== $this->port) {
            $res['Port'] = $this->port;
        }

        if (null !== $this->productCode) {
            $res['ProductCode'] = $this->productCode;
        }

        if (null !== $this->productId) {
            $res['ProductId'] = $this->productId;
        }

        if (null !== $this->userName) {
            $res['UserName'] = $this->userName;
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
        if (isset($map['AuditStatus'])) {
            $model->auditStatus = $map['AuditStatus'];
        }

        if (isset($map['ConfigRiskStatus'])) {
            $model->configRiskStatus = $map['ConfigRiskStatus'];
        }

        if (isset($map['DbNames'])) {
            $model->dbNames = $map['DbNames'];
        }

        if (isset($map['DdrStatus'])) {
            $model->ddrStatus = $map['DdrStatus'];
        }

        if (isset($map['EngineType'])) {
            $model->engineType = $map['EngineType'];
        }

        if (isset($map['IdentifyStatus'])) {
            $model->identifyStatus = $map['IdentifyStatus'];
        }

        if (isset($map['IncrementDbAutoAuth'])) {
            $model->incrementDbAutoAuth = $map['IncrementDbAutoAuth'];
        }

        if (isset($map['InstanceId'])) {
            $model->instanceId = $map['InstanceId'];
        }

        if (isset($map['InstantlyScan'])) {
            $model->instantlyScan = $map['InstantlyScan'];
        }

        if (isset($map['Password'])) {
            $model->password = $map['Password'];
        }

        if (isset($map['Port'])) {
            $model->port = $map['Port'];
        }

        if (isset($map['ProductCode'])) {
            $model->productCode = $map['ProductCode'];
        }

        if (isset($map['ProductId'])) {
            $model->productId = $map['ProductId'];
        }

        if (isset($map['UserName'])) {
            $model->userName = $map['UserName'];
        }

        return $model;
    }
}
