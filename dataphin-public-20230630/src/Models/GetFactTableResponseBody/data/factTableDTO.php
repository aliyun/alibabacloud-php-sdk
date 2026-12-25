<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetFactTableResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetFactTableResponseBody\data\factTableDTO\bizProcessDTOS;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetFactTableResponseBody\data\factTableDTO\dataDomain;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetFactTableResponseBody\data\factTableDTO\mainTable;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetFactTableResponseBody\data\factTableDTO\pkAttribute;

class factTableDTO extends Model
{
    /**
     * @var bool
     */
    public $allowRebuild;

    /**
     * @var string
     */
    public $bizEndCondition;

    /**
     * @var string
     */
    public $bizMainTable;

    /**
     * @var string
     */
    public $bizMainTableCondition;

    /**
     * @var string
     */
    public $bizMainTableLogic;

    /**
     * @var string
     */
    public $bizMainTableLogicName;

    /**
     * @var int
     */
    public $bizMainTableType;

    /**
     * @var string
     */
    public $bizOwner;

    /**
     * @var string
     */
    public $bizOwnerName;

    /**
     * @var bizProcessDTOS[]
     */
    public $bizProcessDTOS;

    /**
     * @var int[]
     */
    public $bizProcessIds;

    /**
     * @var string
     */
    public $bizTimeColumn;

    /**
     * @var int
     */
    public $bizUnitId;

    /**
     * @var string
     */
    public $cn;

    /**
     * @var int
     */
    public $computeType;

    /**
     * @var dataDomain
     */
    public $dataDomain;

    /**
     * @var string
     */
    public $dataOwner;

    /**
     * @var string
     */
    public $dataOwnerName;

    /**
     * @var string
     */
    public $derivedIndexPartition;

    /**
     * @var string
     */
    public $des;

    /**
     * @var string
     */
    public $gmtCreate;

    /**
     * @var string
     */
    public $gmtModified;

    /**
     * @var bool
     */
    public $hasEventTimeAttribute;

    /**
     * @var bool
     */
    public $hasProd;

    /**
     * @var int
     */
    public $id;

    /**
     * @var bool
     */
    public $isBizMainTableParamView;

    /**
     * @var string
     */
    public $lastModifier;

    /**
     * @var string
     */
    public $lastModifierName;

    /**
     * @var mainTable
     */
    public $mainTable;

    /**
     * @var int
     */
    public $modelLifecycle;

    /**
     * @var int
     */
    public $modelType;

    /**
     * @var string
     */
    public $name;

    /**
     * @var bool
     */
    public $needPublish;

    /**
     * @var string
     */
    public $opsOwner;

    /**
     * @var string
     */
    public $opsOwnerName;

    /**
     * @var string
     */
    public $owner;

    /**
     * @var string
     */
    public $ownerName;

    /**
     * @var int
     */
    public $periodType;

    /**
     * @var pkAttribute
     */
    public $pkAttribute;

    /**
     * @var string
     */
    public $projectCn;

    /**
     * @var int
     */
    public $projectId;

    /**
     * @var string
     */
    public $projectName;

    /**
     * @var int
     */
    public $status;

    /**
     * @var int
     */
    public $suffixType;

    /**
     * @var int
     */
    public $tenantId;
    protected $_name = [
        'allowRebuild' => 'AllowRebuild',
        'bizEndCondition' => 'BizEndCondition',
        'bizMainTable' => 'BizMainTable',
        'bizMainTableCondition' => 'BizMainTableCondition',
        'bizMainTableLogic' => 'BizMainTableLogic',
        'bizMainTableLogicName' => 'BizMainTableLogicName',
        'bizMainTableType' => 'BizMainTableType',
        'bizOwner' => 'BizOwner',
        'bizOwnerName' => 'BizOwnerName',
        'bizProcessDTOS' => 'BizProcessDTOS',
        'bizProcessIds' => 'BizProcessIds',
        'bizTimeColumn' => 'BizTimeColumn',
        'bizUnitId' => 'BizUnitId',
        'cn' => 'Cn',
        'computeType' => 'ComputeType',
        'dataDomain' => 'DataDomain',
        'dataOwner' => 'DataOwner',
        'dataOwnerName' => 'DataOwnerName',
        'derivedIndexPartition' => 'DerivedIndexPartition',
        'des' => 'Des',
        'gmtCreate' => 'GmtCreate',
        'gmtModified' => 'GmtModified',
        'hasEventTimeAttribute' => 'HasEventTimeAttribute',
        'hasProd' => 'HasProd',
        'id' => 'Id',
        'isBizMainTableParamView' => 'IsBizMainTableParamView',
        'lastModifier' => 'LastModifier',
        'lastModifierName' => 'LastModifierName',
        'mainTable' => 'MainTable',
        'modelLifecycle' => 'ModelLifecycle',
        'modelType' => 'ModelType',
        'name' => 'Name',
        'needPublish' => 'NeedPublish',
        'opsOwner' => 'OpsOwner',
        'opsOwnerName' => 'OpsOwnerName',
        'owner' => 'Owner',
        'ownerName' => 'OwnerName',
        'periodType' => 'PeriodType',
        'pkAttribute' => 'PkAttribute',
        'projectCn' => 'ProjectCn',
        'projectId' => 'ProjectId',
        'projectName' => 'ProjectName',
        'status' => 'Status',
        'suffixType' => 'SuffixType',
        'tenantId' => 'TenantId',
    ];

    public function validate()
    {
        if (\is_array($this->bizProcessDTOS)) {
            Model::validateArray($this->bizProcessDTOS);
        }
        if (\is_array($this->bizProcessIds)) {
            Model::validateArray($this->bizProcessIds);
        }
        if (null !== $this->dataDomain) {
            $this->dataDomain->validate();
        }
        if (null !== $this->mainTable) {
            $this->mainTable->validate();
        }
        if (null !== $this->pkAttribute) {
            $this->pkAttribute->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->allowRebuild) {
            $res['AllowRebuild'] = $this->allowRebuild;
        }

        if (null !== $this->bizEndCondition) {
            $res['BizEndCondition'] = $this->bizEndCondition;
        }

        if (null !== $this->bizMainTable) {
            $res['BizMainTable'] = $this->bizMainTable;
        }

        if (null !== $this->bizMainTableCondition) {
            $res['BizMainTableCondition'] = $this->bizMainTableCondition;
        }

        if (null !== $this->bizMainTableLogic) {
            $res['BizMainTableLogic'] = $this->bizMainTableLogic;
        }

        if (null !== $this->bizMainTableLogicName) {
            $res['BizMainTableLogicName'] = $this->bizMainTableLogicName;
        }

        if (null !== $this->bizMainTableType) {
            $res['BizMainTableType'] = $this->bizMainTableType;
        }

        if (null !== $this->bizOwner) {
            $res['BizOwner'] = $this->bizOwner;
        }

        if (null !== $this->bizOwnerName) {
            $res['BizOwnerName'] = $this->bizOwnerName;
        }

        if (null !== $this->bizProcessDTOS) {
            if (\is_array($this->bizProcessDTOS)) {
                $res['BizProcessDTOS'] = [];
                $n1 = 0;
                foreach ($this->bizProcessDTOS as $item1) {
                    $res['BizProcessDTOS'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->bizProcessIds) {
            if (\is_array($this->bizProcessIds)) {
                $res['BizProcessIds'] = [];
                $n1 = 0;
                foreach ($this->bizProcessIds as $item1) {
                    $res['BizProcessIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->bizTimeColumn) {
            $res['BizTimeColumn'] = $this->bizTimeColumn;
        }

        if (null !== $this->bizUnitId) {
            $res['BizUnitId'] = $this->bizUnitId;
        }

        if (null !== $this->cn) {
            $res['Cn'] = $this->cn;
        }

        if (null !== $this->computeType) {
            $res['ComputeType'] = $this->computeType;
        }

        if (null !== $this->dataDomain) {
            $res['DataDomain'] = null !== $this->dataDomain ? $this->dataDomain->toArray($noStream) : $this->dataDomain;
        }

        if (null !== $this->dataOwner) {
            $res['DataOwner'] = $this->dataOwner;
        }

        if (null !== $this->dataOwnerName) {
            $res['DataOwnerName'] = $this->dataOwnerName;
        }

        if (null !== $this->derivedIndexPartition) {
            $res['DerivedIndexPartition'] = $this->derivedIndexPartition;
        }

        if (null !== $this->des) {
            $res['Des'] = $this->des;
        }

        if (null !== $this->gmtCreate) {
            $res['GmtCreate'] = $this->gmtCreate;
        }

        if (null !== $this->gmtModified) {
            $res['GmtModified'] = $this->gmtModified;
        }

        if (null !== $this->hasEventTimeAttribute) {
            $res['HasEventTimeAttribute'] = $this->hasEventTimeAttribute;
        }

        if (null !== $this->hasProd) {
            $res['HasProd'] = $this->hasProd;
        }

        if (null !== $this->id) {
            $res['Id'] = $this->id;
        }

        if (null !== $this->isBizMainTableParamView) {
            $res['IsBizMainTableParamView'] = $this->isBizMainTableParamView;
        }

        if (null !== $this->lastModifier) {
            $res['LastModifier'] = $this->lastModifier;
        }

        if (null !== $this->lastModifierName) {
            $res['LastModifierName'] = $this->lastModifierName;
        }

        if (null !== $this->mainTable) {
            $res['MainTable'] = null !== $this->mainTable ? $this->mainTable->toArray($noStream) : $this->mainTable;
        }

        if (null !== $this->modelLifecycle) {
            $res['ModelLifecycle'] = $this->modelLifecycle;
        }

        if (null !== $this->modelType) {
            $res['ModelType'] = $this->modelType;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->needPublish) {
            $res['NeedPublish'] = $this->needPublish;
        }

        if (null !== $this->opsOwner) {
            $res['OpsOwner'] = $this->opsOwner;
        }

        if (null !== $this->opsOwnerName) {
            $res['OpsOwnerName'] = $this->opsOwnerName;
        }

        if (null !== $this->owner) {
            $res['Owner'] = $this->owner;
        }

        if (null !== $this->ownerName) {
            $res['OwnerName'] = $this->ownerName;
        }

        if (null !== $this->periodType) {
            $res['PeriodType'] = $this->periodType;
        }

        if (null !== $this->pkAttribute) {
            $res['PkAttribute'] = null !== $this->pkAttribute ? $this->pkAttribute->toArray($noStream) : $this->pkAttribute;
        }

        if (null !== $this->projectCn) {
            $res['ProjectCn'] = $this->projectCn;
        }

        if (null !== $this->projectId) {
            $res['ProjectId'] = $this->projectId;
        }

        if (null !== $this->projectName) {
            $res['ProjectName'] = $this->projectName;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->suffixType) {
            $res['SuffixType'] = $this->suffixType;
        }

        if (null !== $this->tenantId) {
            $res['TenantId'] = $this->tenantId;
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
        if (isset($map['AllowRebuild'])) {
            $model->allowRebuild = $map['AllowRebuild'];
        }

        if (isset($map['BizEndCondition'])) {
            $model->bizEndCondition = $map['BizEndCondition'];
        }

        if (isset($map['BizMainTable'])) {
            $model->bizMainTable = $map['BizMainTable'];
        }

        if (isset($map['BizMainTableCondition'])) {
            $model->bizMainTableCondition = $map['BizMainTableCondition'];
        }

        if (isset($map['BizMainTableLogic'])) {
            $model->bizMainTableLogic = $map['BizMainTableLogic'];
        }

        if (isset($map['BizMainTableLogicName'])) {
            $model->bizMainTableLogicName = $map['BizMainTableLogicName'];
        }

        if (isset($map['BizMainTableType'])) {
            $model->bizMainTableType = $map['BizMainTableType'];
        }

        if (isset($map['BizOwner'])) {
            $model->bizOwner = $map['BizOwner'];
        }

        if (isset($map['BizOwnerName'])) {
            $model->bizOwnerName = $map['BizOwnerName'];
        }

        if (isset($map['BizProcessDTOS'])) {
            if (!empty($map['BizProcessDTOS'])) {
                $model->bizProcessDTOS = [];
                $n1 = 0;
                foreach ($map['BizProcessDTOS'] as $item1) {
                    $model->bizProcessDTOS[$n1] = bizProcessDTOS::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['BizProcessIds'])) {
            if (!empty($map['BizProcessIds'])) {
                $model->bizProcessIds = [];
                $n1 = 0;
                foreach ($map['BizProcessIds'] as $item1) {
                    $model->bizProcessIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['BizTimeColumn'])) {
            $model->bizTimeColumn = $map['BizTimeColumn'];
        }

        if (isset($map['BizUnitId'])) {
            $model->bizUnitId = $map['BizUnitId'];
        }

        if (isset($map['Cn'])) {
            $model->cn = $map['Cn'];
        }

        if (isset($map['ComputeType'])) {
            $model->computeType = $map['ComputeType'];
        }

        if (isset($map['DataDomain'])) {
            $model->dataDomain = dataDomain::fromMap($map['DataDomain']);
        }

        if (isset($map['DataOwner'])) {
            $model->dataOwner = $map['DataOwner'];
        }

        if (isset($map['DataOwnerName'])) {
            $model->dataOwnerName = $map['DataOwnerName'];
        }

        if (isset($map['DerivedIndexPartition'])) {
            $model->derivedIndexPartition = $map['DerivedIndexPartition'];
        }

        if (isset($map['Des'])) {
            $model->des = $map['Des'];
        }

        if (isset($map['GmtCreate'])) {
            $model->gmtCreate = $map['GmtCreate'];
        }

        if (isset($map['GmtModified'])) {
            $model->gmtModified = $map['GmtModified'];
        }

        if (isset($map['HasEventTimeAttribute'])) {
            $model->hasEventTimeAttribute = $map['HasEventTimeAttribute'];
        }

        if (isset($map['HasProd'])) {
            $model->hasProd = $map['HasProd'];
        }

        if (isset($map['Id'])) {
            $model->id = $map['Id'];
        }

        if (isset($map['IsBizMainTableParamView'])) {
            $model->isBizMainTableParamView = $map['IsBizMainTableParamView'];
        }

        if (isset($map['LastModifier'])) {
            $model->lastModifier = $map['LastModifier'];
        }

        if (isset($map['LastModifierName'])) {
            $model->lastModifierName = $map['LastModifierName'];
        }

        if (isset($map['MainTable'])) {
            $model->mainTable = mainTable::fromMap($map['MainTable']);
        }

        if (isset($map['ModelLifecycle'])) {
            $model->modelLifecycle = $map['ModelLifecycle'];
        }

        if (isset($map['ModelType'])) {
            $model->modelType = $map['ModelType'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['NeedPublish'])) {
            $model->needPublish = $map['NeedPublish'];
        }

        if (isset($map['OpsOwner'])) {
            $model->opsOwner = $map['OpsOwner'];
        }

        if (isset($map['OpsOwnerName'])) {
            $model->opsOwnerName = $map['OpsOwnerName'];
        }

        if (isset($map['Owner'])) {
            $model->owner = $map['Owner'];
        }

        if (isset($map['OwnerName'])) {
            $model->ownerName = $map['OwnerName'];
        }

        if (isset($map['PeriodType'])) {
            $model->periodType = $map['PeriodType'];
        }

        if (isset($map['PkAttribute'])) {
            $model->pkAttribute = pkAttribute::fromMap($map['PkAttribute']);
        }

        if (isset($map['ProjectCn'])) {
            $model->projectCn = $map['ProjectCn'];
        }

        if (isset($map['ProjectId'])) {
            $model->projectId = $map['ProjectId'];
        }

        if (isset($map['ProjectName'])) {
            $model->projectName = $map['ProjectName'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['SuffixType'])) {
            $model->suffixType = $map['SuffixType'];
        }

        if (isset($map['TenantId'])) {
            $model->tenantId = $map['TenantId'];
        }

        return $model;
    }
}
