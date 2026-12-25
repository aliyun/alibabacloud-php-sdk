<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetDimTableResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetDimTableResponseBody\data\dimDTO\dataDomain;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetDimTableResponseBody\data\dimDTO\enumDimensionValueList;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetDimTableResponseBody\data\dimDTO\levelConfig;

class dimDTO extends Model
{
    /**
     * @var bool
     */
    public $allowRebuild;

    /**
     * @var string
     */
    public $assetOwnerId;

    /**
     * @var string
     */
    public $assetOwnerName;

    /**
     * @var int
     */
    public $attributeId;

    /**
     * @var int
     */
    public $bizObjectId;

    /**
     * @var string
     */
    public $bizOwner;

    /**
     * @var string
     */
    public $bizOwnerName;

    /**
     * @var string
     */
    public $bizUnitCn;

    /**
     * @var int
     */
    public $bizUnitId;

    /**
     * @var string
     */
    public $bizUnitName;

    /**
     * @var int[]
     */
    public $bridgeDimIds;

    /**
     * @var string
     */
    public $cn;

    /**
     * @var string
     */
    public $columnDataType;

    /**
     * @var string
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
    public $designArchiveLogic;

    /**
     * @var string
     */
    public $designGmtCreate;

    /**
     * @var string
     */
    public $designGmtModified;

    /**
     * @var bool
     */
    public $designIsArchive;

    /**
     * @var string
     */
    public $designLastModifier;

    /**
     * @var int
     */
    public $designLifecycle;

    /**
     * @var string
     */
    public $designOwner;

    /**
     * @var string
     */
    public $designStatus;

    /**
     * @var string
     */
    public $devOwnerId;

    /**
     * @var string
     */
    public $devOwnerName;

    /**
     * @var string
     */
    public $dimColumnDesc;

    /**
     * @var string
     */
    public $dimColumnName;

    /**
     * @var string
     */
    public $dimensionPk;

    /**
     * @var string
     */
    public $dimensionPkCn;

    /**
     * @var string
     */
    public $dimensionPkDataType;

    /**
     * @var int
     */
    public $dimensionPkId;

    /**
     * @var string
     */
    public $dimensionPkLogic;

    /**
     * @var string
     */
    public $dimensionPkSourceTable;

    /**
     * @var string
     */
    public $dimensionType;

    /**
     * @var enumDimensionValueList[]
     */
    public $enumDimensionValueList;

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
    public $hasProdDimTable;

    /**
     * @var int
     */
    public $id;

    /**
     * @var bool
     */
    public $isCompositePk;

    /**
     * @var string
     */
    public $lastModifier;

    /**
     * @var string
     */
    public $lastModifierName;

    /**
     * @var levelConfig
     */
    public $levelConfig;

    /**
     * @var int
     */
    public $mainDimId;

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
    public $parentDimensionId;

    /**
     * @var string
     */
    public $periodType;

    /**
     * @var bool
     */
    public $physicalColumnExist;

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
     * @var string
     */
    public $roleCnForIndex;

    /**
     * @var string
     */
    public $roleForIndex;

    /**
     * @var int
     */
    public $status;

    /**
     * @var int
     */
    public $tenantId;
    protected $_name = [
        'allowRebuild' => 'AllowRebuild',
        'assetOwnerId' => 'AssetOwnerId',
        'assetOwnerName' => 'AssetOwnerName',
        'attributeId' => 'AttributeId',
        'bizObjectId' => 'BizObjectId',
        'bizOwner' => 'BizOwner',
        'bizOwnerName' => 'BizOwnerName',
        'bizUnitCn' => 'BizUnitCn',
        'bizUnitId' => 'BizUnitId',
        'bizUnitName' => 'BizUnitName',
        'bridgeDimIds' => 'BridgeDimIds',
        'cn' => 'Cn',
        'columnDataType' => 'ColumnDataType',
        'computeType' => 'ComputeType',
        'dataDomain' => 'DataDomain',
        'dataOwner' => 'DataOwner',
        'dataOwnerName' => 'DataOwnerName',
        'derivedIndexPartition' => 'DerivedIndexPartition',
        'des' => 'Des',
        'designArchiveLogic' => 'DesignArchiveLogic',
        'designGmtCreate' => 'DesignGmtCreate',
        'designGmtModified' => 'DesignGmtModified',
        'designIsArchive' => 'DesignIsArchive',
        'designLastModifier' => 'DesignLastModifier',
        'designLifecycle' => 'DesignLifecycle',
        'designOwner' => 'DesignOwner',
        'designStatus' => 'DesignStatus',
        'devOwnerId' => 'DevOwnerId',
        'devOwnerName' => 'DevOwnerName',
        'dimColumnDesc' => 'DimColumnDesc',
        'dimColumnName' => 'DimColumnName',
        'dimensionPk' => 'DimensionPk',
        'dimensionPkCn' => 'DimensionPkCn',
        'dimensionPkDataType' => 'DimensionPkDataType',
        'dimensionPkId' => 'DimensionPkId',
        'dimensionPkLogic' => 'DimensionPkLogic',
        'dimensionPkSourceTable' => 'DimensionPkSourceTable',
        'dimensionType' => 'DimensionType',
        'enumDimensionValueList' => 'EnumDimensionValueList',
        'gmtCreate' => 'GmtCreate',
        'gmtModified' => 'GmtModified',
        'hasProdDimTable' => 'HasProdDimTable',
        'id' => 'Id',
        'isCompositePk' => 'IsCompositePk',
        'lastModifier' => 'LastModifier',
        'lastModifierName' => 'LastModifierName',
        'levelConfig' => 'LevelConfig',
        'mainDimId' => 'MainDimId',
        'name' => 'Name',
        'needPublish' => 'NeedPublish',
        'opsOwner' => 'OpsOwner',
        'opsOwnerName' => 'OpsOwnerName',
        'owner' => 'Owner',
        'ownerName' => 'OwnerName',
        'parentDimensionId' => 'ParentDimensionId',
        'periodType' => 'PeriodType',
        'physicalColumnExist' => 'PhysicalColumnExist',
        'projectCn' => 'ProjectCn',
        'projectId' => 'ProjectId',
        'projectName' => 'ProjectName',
        'roleCnForIndex' => 'RoleCnForIndex',
        'roleForIndex' => 'RoleForIndex',
        'status' => 'Status',
        'tenantId' => 'TenantId',
    ];

    public function validate()
    {
        if (\is_array($this->bridgeDimIds)) {
            Model::validateArray($this->bridgeDimIds);
        }
        if (null !== $this->dataDomain) {
            $this->dataDomain->validate();
        }
        if (\is_array($this->enumDimensionValueList)) {
            Model::validateArray($this->enumDimensionValueList);
        }
        if (null !== $this->levelConfig) {
            $this->levelConfig->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->allowRebuild) {
            $res['AllowRebuild'] = $this->allowRebuild;
        }

        if (null !== $this->assetOwnerId) {
            $res['AssetOwnerId'] = $this->assetOwnerId;
        }

        if (null !== $this->assetOwnerName) {
            $res['AssetOwnerName'] = $this->assetOwnerName;
        }

        if (null !== $this->attributeId) {
            $res['AttributeId'] = $this->attributeId;
        }

        if (null !== $this->bizObjectId) {
            $res['BizObjectId'] = $this->bizObjectId;
        }

        if (null !== $this->bizOwner) {
            $res['BizOwner'] = $this->bizOwner;
        }

        if (null !== $this->bizOwnerName) {
            $res['BizOwnerName'] = $this->bizOwnerName;
        }

        if (null !== $this->bizUnitCn) {
            $res['BizUnitCn'] = $this->bizUnitCn;
        }

        if (null !== $this->bizUnitId) {
            $res['BizUnitId'] = $this->bizUnitId;
        }

        if (null !== $this->bizUnitName) {
            $res['BizUnitName'] = $this->bizUnitName;
        }

        if (null !== $this->bridgeDimIds) {
            if (\is_array($this->bridgeDimIds)) {
                $res['BridgeDimIds'] = [];
                $n1 = 0;
                foreach ($this->bridgeDimIds as $item1) {
                    $res['BridgeDimIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->cn) {
            $res['Cn'] = $this->cn;
        }

        if (null !== $this->columnDataType) {
            $res['ColumnDataType'] = $this->columnDataType;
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

        if (null !== $this->designArchiveLogic) {
            $res['DesignArchiveLogic'] = $this->designArchiveLogic;
        }

        if (null !== $this->designGmtCreate) {
            $res['DesignGmtCreate'] = $this->designGmtCreate;
        }

        if (null !== $this->designGmtModified) {
            $res['DesignGmtModified'] = $this->designGmtModified;
        }

        if (null !== $this->designIsArchive) {
            $res['DesignIsArchive'] = $this->designIsArchive;
        }

        if (null !== $this->designLastModifier) {
            $res['DesignLastModifier'] = $this->designLastModifier;
        }

        if (null !== $this->designLifecycle) {
            $res['DesignLifecycle'] = $this->designLifecycle;
        }

        if (null !== $this->designOwner) {
            $res['DesignOwner'] = $this->designOwner;
        }

        if (null !== $this->designStatus) {
            $res['DesignStatus'] = $this->designStatus;
        }

        if (null !== $this->devOwnerId) {
            $res['DevOwnerId'] = $this->devOwnerId;
        }

        if (null !== $this->devOwnerName) {
            $res['DevOwnerName'] = $this->devOwnerName;
        }

        if (null !== $this->dimColumnDesc) {
            $res['DimColumnDesc'] = $this->dimColumnDesc;
        }

        if (null !== $this->dimColumnName) {
            $res['DimColumnName'] = $this->dimColumnName;
        }

        if (null !== $this->dimensionPk) {
            $res['DimensionPk'] = $this->dimensionPk;
        }

        if (null !== $this->dimensionPkCn) {
            $res['DimensionPkCn'] = $this->dimensionPkCn;
        }

        if (null !== $this->dimensionPkDataType) {
            $res['DimensionPkDataType'] = $this->dimensionPkDataType;
        }

        if (null !== $this->dimensionPkId) {
            $res['DimensionPkId'] = $this->dimensionPkId;
        }

        if (null !== $this->dimensionPkLogic) {
            $res['DimensionPkLogic'] = $this->dimensionPkLogic;
        }

        if (null !== $this->dimensionPkSourceTable) {
            $res['DimensionPkSourceTable'] = $this->dimensionPkSourceTable;
        }

        if (null !== $this->dimensionType) {
            $res['DimensionType'] = $this->dimensionType;
        }

        if (null !== $this->enumDimensionValueList) {
            if (\is_array($this->enumDimensionValueList)) {
                $res['EnumDimensionValueList'] = [];
                $n1 = 0;
                foreach ($this->enumDimensionValueList as $item1) {
                    $res['EnumDimensionValueList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->gmtCreate) {
            $res['GmtCreate'] = $this->gmtCreate;
        }

        if (null !== $this->gmtModified) {
            $res['GmtModified'] = $this->gmtModified;
        }

        if (null !== $this->hasProdDimTable) {
            $res['HasProdDimTable'] = $this->hasProdDimTable;
        }

        if (null !== $this->id) {
            $res['Id'] = $this->id;
        }

        if (null !== $this->isCompositePk) {
            $res['IsCompositePk'] = $this->isCompositePk;
        }

        if (null !== $this->lastModifier) {
            $res['LastModifier'] = $this->lastModifier;
        }

        if (null !== $this->lastModifierName) {
            $res['LastModifierName'] = $this->lastModifierName;
        }

        if (null !== $this->levelConfig) {
            $res['LevelConfig'] = null !== $this->levelConfig ? $this->levelConfig->toArray($noStream) : $this->levelConfig;
        }

        if (null !== $this->mainDimId) {
            $res['MainDimId'] = $this->mainDimId;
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

        if (null !== $this->parentDimensionId) {
            $res['ParentDimensionId'] = $this->parentDimensionId;
        }

        if (null !== $this->periodType) {
            $res['PeriodType'] = $this->periodType;
        }

        if (null !== $this->physicalColumnExist) {
            $res['PhysicalColumnExist'] = $this->physicalColumnExist;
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

        if (null !== $this->roleCnForIndex) {
            $res['RoleCnForIndex'] = $this->roleCnForIndex;
        }

        if (null !== $this->roleForIndex) {
            $res['RoleForIndex'] = $this->roleForIndex;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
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

        if (isset($map['AssetOwnerId'])) {
            $model->assetOwnerId = $map['AssetOwnerId'];
        }

        if (isset($map['AssetOwnerName'])) {
            $model->assetOwnerName = $map['AssetOwnerName'];
        }

        if (isset($map['AttributeId'])) {
            $model->attributeId = $map['AttributeId'];
        }

        if (isset($map['BizObjectId'])) {
            $model->bizObjectId = $map['BizObjectId'];
        }

        if (isset($map['BizOwner'])) {
            $model->bizOwner = $map['BizOwner'];
        }

        if (isset($map['BizOwnerName'])) {
            $model->bizOwnerName = $map['BizOwnerName'];
        }

        if (isset($map['BizUnitCn'])) {
            $model->bizUnitCn = $map['BizUnitCn'];
        }

        if (isset($map['BizUnitId'])) {
            $model->bizUnitId = $map['BizUnitId'];
        }

        if (isset($map['BizUnitName'])) {
            $model->bizUnitName = $map['BizUnitName'];
        }

        if (isset($map['BridgeDimIds'])) {
            if (!empty($map['BridgeDimIds'])) {
                $model->bridgeDimIds = [];
                $n1 = 0;
                foreach ($map['BridgeDimIds'] as $item1) {
                    $model->bridgeDimIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Cn'])) {
            $model->cn = $map['Cn'];
        }

        if (isset($map['ColumnDataType'])) {
            $model->columnDataType = $map['ColumnDataType'];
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

        if (isset($map['DesignArchiveLogic'])) {
            $model->designArchiveLogic = $map['DesignArchiveLogic'];
        }

        if (isset($map['DesignGmtCreate'])) {
            $model->designGmtCreate = $map['DesignGmtCreate'];
        }

        if (isset($map['DesignGmtModified'])) {
            $model->designGmtModified = $map['DesignGmtModified'];
        }

        if (isset($map['DesignIsArchive'])) {
            $model->designIsArchive = $map['DesignIsArchive'];
        }

        if (isset($map['DesignLastModifier'])) {
            $model->designLastModifier = $map['DesignLastModifier'];
        }

        if (isset($map['DesignLifecycle'])) {
            $model->designLifecycle = $map['DesignLifecycle'];
        }

        if (isset($map['DesignOwner'])) {
            $model->designOwner = $map['DesignOwner'];
        }

        if (isset($map['DesignStatus'])) {
            $model->designStatus = $map['DesignStatus'];
        }

        if (isset($map['DevOwnerId'])) {
            $model->devOwnerId = $map['DevOwnerId'];
        }

        if (isset($map['DevOwnerName'])) {
            $model->devOwnerName = $map['DevOwnerName'];
        }

        if (isset($map['DimColumnDesc'])) {
            $model->dimColumnDesc = $map['DimColumnDesc'];
        }

        if (isset($map['DimColumnName'])) {
            $model->dimColumnName = $map['DimColumnName'];
        }

        if (isset($map['DimensionPk'])) {
            $model->dimensionPk = $map['DimensionPk'];
        }

        if (isset($map['DimensionPkCn'])) {
            $model->dimensionPkCn = $map['DimensionPkCn'];
        }

        if (isset($map['DimensionPkDataType'])) {
            $model->dimensionPkDataType = $map['DimensionPkDataType'];
        }

        if (isset($map['DimensionPkId'])) {
            $model->dimensionPkId = $map['DimensionPkId'];
        }

        if (isset($map['DimensionPkLogic'])) {
            $model->dimensionPkLogic = $map['DimensionPkLogic'];
        }

        if (isset($map['DimensionPkSourceTable'])) {
            $model->dimensionPkSourceTable = $map['DimensionPkSourceTable'];
        }

        if (isset($map['DimensionType'])) {
            $model->dimensionType = $map['DimensionType'];
        }

        if (isset($map['EnumDimensionValueList'])) {
            if (!empty($map['EnumDimensionValueList'])) {
                $model->enumDimensionValueList = [];
                $n1 = 0;
                foreach ($map['EnumDimensionValueList'] as $item1) {
                    $model->enumDimensionValueList[$n1] = enumDimensionValueList::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['GmtCreate'])) {
            $model->gmtCreate = $map['GmtCreate'];
        }

        if (isset($map['GmtModified'])) {
            $model->gmtModified = $map['GmtModified'];
        }

        if (isset($map['HasProdDimTable'])) {
            $model->hasProdDimTable = $map['HasProdDimTable'];
        }

        if (isset($map['Id'])) {
            $model->id = $map['Id'];
        }

        if (isset($map['IsCompositePk'])) {
            $model->isCompositePk = $map['IsCompositePk'];
        }

        if (isset($map['LastModifier'])) {
            $model->lastModifier = $map['LastModifier'];
        }

        if (isset($map['LastModifierName'])) {
            $model->lastModifierName = $map['LastModifierName'];
        }

        if (isset($map['LevelConfig'])) {
            $model->levelConfig = levelConfig::fromMap($map['LevelConfig']);
        }

        if (isset($map['MainDimId'])) {
            $model->mainDimId = $map['MainDimId'];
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

        if (isset($map['ParentDimensionId'])) {
            $model->parentDimensionId = $map['ParentDimensionId'];
        }

        if (isset($map['PeriodType'])) {
            $model->periodType = $map['PeriodType'];
        }

        if (isset($map['PhysicalColumnExist'])) {
            $model->physicalColumnExist = $map['PhysicalColumnExist'];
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

        if (isset($map['RoleCnForIndex'])) {
            $model->roleCnForIndex = $map['RoleCnForIndex'];
        }

        if (isset($map['RoleForIndex'])) {
            $model->roleForIndex = $map['RoleForIndex'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['TenantId'])) {
            $model->tenantId = $map['TenantId'];
        }

        return $model;
    }
}
