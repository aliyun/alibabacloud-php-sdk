<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dmsenterprise\V20181101\Models\ListInstancesResponseBody\instanceList;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dmsenterprise\V20181101\Models\ListInstancesResponseBody\instanceList\instance\ownerIdList;
use AlibabaCloud\SDK\Dmsenterprise\V20181101\Models\ListInstancesResponseBody\instanceList\instance\ownerNameList;
use AlibabaCloud\SDK\Dmsenterprise\V20181101\Models\ListInstancesResponseBody\instanceList\instance\standardGroup;

class instance extends Model
{
    /**
     * @var string
     */
    public $dataLinkName;

    /**
     * @var string
     */
    public $databasePassword;

    /**
     * @var string
     */
    public $databaseUser;

    /**
     * @var string
     */
    public $dbaId;

    /**
     * @var string
     */
    public $dbaNickName;

    /**
     * @var int
     */
    public $ddlOnline;

    /**
     * @var string
     */
    public $ecsInstanceId;

    /**
     * @var string
     */
    public $ecsRegion;

    /**
     * @var string
     */
    public $envType;

    /**
     * @var int
     */
    public $exportTimeout;

    /**
     * @var string
     */
    public $host;

    /**
     * @var string
     */
    public $instanceAlias;

    /**
     * @var string
     */
    public $instanceId;

    /**
     * @var string
     */
    public $instanceSource;

    /**
     * @var string
     */
    public $instanceType;

    /**
     * @var ownerIdList
     */
    public $ownerIdList;

    /**
     * @var ownerNameList
     */
    public $ownerNameList;

    /**
     * @var int
     */
    public $port;

    /**
     * @var int
     */
    public $queryTimeout;

    /**
     * @var string
     */
    public $safeRuleId;

    /**
     * @var bool
     */
    public $sellSitd;

    /**
     * @var string
     */
    public $sellTrust;

    /**
     * @var string
     */
    public $sid;

    /**
     * @var standardGroup
     */
    public $standardGroup;

    /**
     * @var string
     */
    public $state;

    /**
     * @var int
     */
    public $useDsql;

    /**
     * @var int
     */
    public $useSsl;

    /**
     * @var string
     */
    public $vpcId;
    protected $_name = [
        'dataLinkName' => 'DataLinkName',
        'databasePassword' => 'DatabasePassword',
        'databaseUser' => 'DatabaseUser',
        'dbaId' => 'DbaId',
        'dbaNickName' => 'DbaNickName',
        'ddlOnline' => 'DdlOnline',
        'ecsInstanceId' => 'EcsInstanceId',
        'ecsRegion' => 'EcsRegion',
        'envType' => 'EnvType',
        'exportTimeout' => 'ExportTimeout',
        'host' => 'Host',
        'instanceAlias' => 'InstanceAlias',
        'instanceId' => 'InstanceId',
        'instanceSource' => 'InstanceSource',
        'instanceType' => 'InstanceType',
        'ownerIdList' => 'OwnerIdList',
        'ownerNameList' => 'OwnerNameList',
        'port' => 'Port',
        'queryTimeout' => 'QueryTimeout',
        'safeRuleId' => 'SafeRuleId',
        'sellSitd' => 'SellSitd',
        'sellTrust' => 'SellTrust',
        'sid' => 'Sid',
        'standardGroup' => 'StandardGroup',
        'state' => 'State',
        'useDsql' => 'UseDsql',
        'useSsl' => 'UseSsl',
        'vpcId' => 'VpcId',
    ];

    public function validate()
    {
        if (null !== $this->ownerIdList) {
            $this->ownerIdList->validate();
        }
        if (null !== $this->ownerNameList) {
            $this->ownerNameList->validate();
        }
        if (null !== $this->standardGroup) {
            $this->standardGroup->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->dataLinkName) {
            $res['DataLinkName'] = $this->dataLinkName;
        }

        if (null !== $this->databasePassword) {
            $res['DatabasePassword'] = $this->databasePassword;
        }

        if (null !== $this->databaseUser) {
            $res['DatabaseUser'] = $this->databaseUser;
        }

        if (null !== $this->dbaId) {
            $res['DbaId'] = $this->dbaId;
        }

        if (null !== $this->dbaNickName) {
            $res['DbaNickName'] = $this->dbaNickName;
        }

        if (null !== $this->ddlOnline) {
            $res['DdlOnline'] = $this->ddlOnline;
        }

        if (null !== $this->ecsInstanceId) {
            $res['EcsInstanceId'] = $this->ecsInstanceId;
        }

        if (null !== $this->ecsRegion) {
            $res['EcsRegion'] = $this->ecsRegion;
        }

        if (null !== $this->envType) {
            $res['EnvType'] = $this->envType;
        }

        if (null !== $this->exportTimeout) {
            $res['ExportTimeout'] = $this->exportTimeout;
        }

        if (null !== $this->host) {
            $res['Host'] = $this->host;
        }

        if (null !== $this->instanceAlias) {
            $res['InstanceAlias'] = $this->instanceAlias;
        }

        if (null !== $this->instanceId) {
            $res['InstanceId'] = $this->instanceId;
        }

        if (null !== $this->instanceSource) {
            $res['InstanceSource'] = $this->instanceSource;
        }

        if (null !== $this->instanceType) {
            $res['InstanceType'] = $this->instanceType;
        }

        if (null !== $this->ownerIdList) {
            $res['OwnerIdList'] = null !== $this->ownerIdList ? $this->ownerIdList->toArray($noStream) : $this->ownerIdList;
        }

        if (null !== $this->ownerNameList) {
            $res['OwnerNameList'] = null !== $this->ownerNameList ? $this->ownerNameList->toArray($noStream) : $this->ownerNameList;
        }

        if (null !== $this->port) {
            $res['Port'] = $this->port;
        }

        if (null !== $this->queryTimeout) {
            $res['QueryTimeout'] = $this->queryTimeout;
        }

        if (null !== $this->safeRuleId) {
            $res['SafeRuleId'] = $this->safeRuleId;
        }

        if (null !== $this->sellSitd) {
            $res['SellSitd'] = $this->sellSitd;
        }

        if (null !== $this->sellTrust) {
            $res['SellTrust'] = $this->sellTrust;
        }

        if (null !== $this->sid) {
            $res['Sid'] = $this->sid;
        }

        if (null !== $this->standardGroup) {
            $res['StandardGroup'] = null !== $this->standardGroup ? $this->standardGroup->toArray($noStream) : $this->standardGroup;
        }

        if (null !== $this->state) {
            $res['State'] = $this->state;
        }

        if (null !== $this->useDsql) {
            $res['UseDsql'] = $this->useDsql;
        }

        if (null !== $this->useSsl) {
            $res['UseSsl'] = $this->useSsl;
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
        if (isset($map['DataLinkName'])) {
            $model->dataLinkName = $map['DataLinkName'];
        }

        if (isset($map['DatabasePassword'])) {
            $model->databasePassword = $map['DatabasePassword'];
        }

        if (isset($map['DatabaseUser'])) {
            $model->databaseUser = $map['DatabaseUser'];
        }

        if (isset($map['DbaId'])) {
            $model->dbaId = $map['DbaId'];
        }

        if (isset($map['DbaNickName'])) {
            $model->dbaNickName = $map['DbaNickName'];
        }

        if (isset($map['DdlOnline'])) {
            $model->ddlOnline = $map['DdlOnline'];
        }

        if (isset($map['EcsInstanceId'])) {
            $model->ecsInstanceId = $map['EcsInstanceId'];
        }

        if (isset($map['EcsRegion'])) {
            $model->ecsRegion = $map['EcsRegion'];
        }

        if (isset($map['EnvType'])) {
            $model->envType = $map['EnvType'];
        }

        if (isset($map['ExportTimeout'])) {
            $model->exportTimeout = $map['ExportTimeout'];
        }

        if (isset($map['Host'])) {
            $model->host = $map['Host'];
        }

        if (isset($map['InstanceAlias'])) {
            $model->instanceAlias = $map['InstanceAlias'];
        }

        if (isset($map['InstanceId'])) {
            $model->instanceId = $map['InstanceId'];
        }

        if (isset($map['InstanceSource'])) {
            $model->instanceSource = $map['InstanceSource'];
        }

        if (isset($map['InstanceType'])) {
            $model->instanceType = $map['InstanceType'];
        }

        if (isset($map['OwnerIdList'])) {
            $model->ownerIdList = ownerIdList::fromMap($map['OwnerIdList']);
        }

        if (isset($map['OwnerNameList'])) {
            $model->ownerNameList = ownerNameList::fromMap($map['OwnerNameList']);
        }

        if (isset($map['Port'])) {
            $model->port = $map['Port'];
        }

        if (isset($map['QueryTimeout'])) {
            $model->queryTimeout = $map['QueryTimeout'];
        }

        if (isset($map['SafeRuleId'])) {
            $model->safeRuleId = $map['SafeRuleId'];
        }

        if (isset($map['SellSitd'])) {
            $model->sellSitd = $map['SellSitd'];
        }

        if (isset($map['SellTrust'])) {
            $model->sellTrust = $map['SellTrust'];
        }

        if (isset($map['Sid'])) {
            $model->sid = $map['Sid'];
        }

        if (isset($map['StandardGroup'])) {
            $model->standardGroup = standardGroup::fromMap($map['StandardGroup']);
        }

        if (isset($map['State'])) {
            $model->state = $map['State'];
        }

        if (isset($map['UseDsql'])) {
            $model->useDsql = $map['UseDsql'];
        }

        if (isset($map['UseSsl'])) {
            $model->useSsl = $map['UseSsl'];
        }

        if (isset($map['VpcId'])) {
            $model->vpcId = $map['VpcId'];
        }

        return $model;
    }
}
