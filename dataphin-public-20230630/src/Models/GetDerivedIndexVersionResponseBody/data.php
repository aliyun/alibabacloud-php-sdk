<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetDerivedIndexVersionResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetDerivedIndexVersionResponseBody\data\catalogDTOS;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetDerivedIndexVersionResponseBody\data\dataDomain;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetDerivedIndexVersionResponseBody\data\parentAtomicIndex;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetDerivedIndexVersionResponseBody\data\parentAtomicIndexes;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetDerivedIndexVersionResponseBody\data\partitions;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetDerivedIndexVersionResponseBody\data\pathList;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetDerivedIndexVersionResponseBody\data\project;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetDerivedIndexVersionResponseBody\data\statPeriod;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetDerivedIndexVersionResponseBody\data\versionDTO;

class data extends Model
{
    /**
     * @var string
     */
    public $bizOwner;

    /**
     * @var string
     */
    public $bizOwnerName;

    /**
     * @var catalogDTOS[]
     */
    public $catalogDTOS;

    /**
     * @var string
     */
    public $cn;

    /**
     * @var string
     */
    public $code;

    /**
     * @var int
     */
    public $computeType;

    /**
     * @var bool
     */
    public $constructionFlag;

    /**
     * @var dataDomain
     */
    public $dataDomain;

    /**
     * @var int
     */
    public $dataDomainId;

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
    public $dataType;

    /**
     * @var string
     */
    public $des;

    /**
     * @var int[]
     */
    public $dimIds;

    /**
     * @var int
     */
    public $dispatchFrequency;

    /**
     * @var int
     */
    public $domainSummaryId;

    /**
     * @var string
     */
    public $domainSummaryName;

    /**
     * @var string
     */
    public $fileId;

    /**
     * @var string
     */
    public $fileName;

    /**
     * @var string
     */
    public $fileOwnerName;

    /**
     * @var string
     */
    public $gmtCreate;

    /**
     * @var string
     */
    public $gmtModified;

    /**
     * @var string
     */
    public $granularityCn;

    /**
     * @var int
     */
    public $granularityId;

    /**
     * @var bool
     */
    public $hasProd;

    /**
     * @var int
     */
    public $id;

    /**
     * @var string
     */
    public $lastModifier;

    /**
     * @var string
     */
    public $lastModifierName;

    /**
     * @var int
     */
    public $lifeCycle;

    /**
     * @var string
     */
    public $logic;

    /**
     * @var bool
     */
    public $logicSwitch;

    /**
     * @var string
     */
    public $name;

    /**
     * @var int
     */
    public $namingMethod;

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
     * @var parentAtomicIndex
     */
    public $parentAtomicIndex;

    /**
     * @var parentAtomicIndexes[]
     */
    public $parentAtomicIndexes;

    /**
     * @var partitions[]
     */
    public $partitions;

    /**
     * @var pathList[]
     */
    public $pathList;

    /**
     * @var int
     */
    public $periodType;

    /**
     * @var string
     */
    public $physicalCatalogTableName;

    /**
     * @var string
     */
    public $physicalColumnDataType;

    /**
     * @var string
     */
    public $physicalColumnDesc;

    /**
     * @var bool
     */
    public $physicalColumnExist;

    /**
     * @var string
     */
    public $physicalColumnName;

    /**
     * @var string
     */
    public $physicalTableDesc;

    /**
     * @var bool
     */
    public $physicalTableExist;

    /**
     * @var string
     */
    public $physicalTableGuid;

    /**
     * @var int
     */
    public $physicalTableLifeCycle;

    /**
     * @var string
     */
    public $physicalTableName;

    /**
     * @var string
     */
    public $physicalTableNodeId;

    /**
     * @var string
     */
    public $physicalTableOwnerName;

    /**
     * @var string
     */
    public $physicalTableUpdateFrequency;

    /**
     * @var project
     */
    public $project;

    /**
     * @var int
     */
    public $servitizationStatus;

    /**
     * @var mixed[]
     */
    public $sourceMetrics;

    /**
     * @var statPeriod
     */
    public $statPeriod;

    /**
     * @var int
     */
    public $status;

    /**
     * @var int
     */
    public $tenantId;

    /**
     * @var int
     */
    public $unitId;

    /**
     * @var string
     */
    public $unitName;

    /**
     * @var int
     */
    public $unitSummaryId;

    /**
     * @var string
     */
    public $unitSummaryName;

    /**
     * @var int
     */
    public $unitType;

    /**
     * @var versionDTO
     */
    public $versionDTO;
    protected $_name = [
        'bizOwner' => 'BizOwner',
        'bizOwnerName' => 'BizOwnerName',
        'catalogDTOS' => 'CatalogDTOS',
        'cn' => 'Cn',
        'code' => 'Code',
        'computeType' => 'ComputeType',
        'constructionFlag' => 'ConstructionFlag',
        'dataDomain' => 'DataDomain',
        'dataDomainId' => 'DataDomainId',
        'dataOwner' => 'DataOwner',
        'dataOwnerName' => 'DataOwnerName',
        'dataType' => 'DataType',
        'des' => 'Des',
        'dimIds' => 'DimIds',
        'dispatchFrequency' => 'DispatchFrequency',
        'domainSummaryId' => 'DomainSummaryId',
        'domainSummaryName' => 'DomainSummaryName',
        'fileId' => 'FileId',
        'fileName' => 'FileName',
        'fileOwnerName' => 'FileOwnerName',
        'gmtCreate' => 'GmtCreate',
        'gmtModified' => 'GmtModified',
        'granularityCn' => 'GranularityCn',
        'granularityId' => 'GranularityId',
        'hasProd' => 'HasProd',
        'id' => 'Id',
        'lastModifier' => 'LastModifier',
        'lastModifierName' => 'LastModifierName',
        'lifeCycle' => 'LifeCycle',
        'logic' => 'Logic',
        'logicSwitch' => 'LogicSwitch',
        'name' => 'Name',
        'namingMethod' => 'NamingMethod',
        'needPublish' => 'NeedPublish',
        'opsOwner' => 'OpsOwner',
        'opsOwnerName' => 'OpsOwnerName',
        'owner' => 'Owner',
        'ownerName' => 'OwnerName',
        'parentAtomicIndex' => 'ParentAtomicIndex',
        'parentAtomicIndexes' => 'ParentAtomicIndexes',
        'partitions' => 'Partitions',
        'pathList' => 'PathList',
        'periodType' => 'PeriodType',
        'physicalCatalogTableName' => 'PhysicalCatalogTableName',
        'physicalColumnDataType' => 'PhysicalColumnDataType',
        'physicalColumnDesc' => 'PhysicalColumnDesc',
        'physicalColumnExist' => 'PhysicalColumnExist',
        'physicalColumnName' => 'PhysicalColumnName',
        'physicalTableDesc' => 'PhysicalTableDesc',
        'physicalTableExist' => 'PhysicalTableExist',
        'physicalTableGuid' => 'PhysicalTableGuid',
        'physicalTableLifeCycle' => 'PhysicalTableLifeCycle',
        'physicalTableName' => 'PhysicalTableName',
        'physicalTableNodeId' => 'PhysicalTableNodeId',
        'physicalTableOwnerName' => 'PhysicalTableOwnerName',
        'physicalTableUpdateFrequency' => 'PhysicalTableUpdateFrequency',
        'project' => 'Project',
        'servitizationStatus' => 'ServitizationStatus',
        'sourceMetrics' => 'SourceMetrics',
        'statPeriod' => 'StatPeriod',
        'status' => 'Status',
        'tenantId' => 'TenantId',
        'unitId' => 'UnitId',
        'unitName' => 'UnitName',
        'unitSummaryId' => 'UnitSummaryId',
        'unitSummaryName' => 'UnitSummaryName',
        'unitType' => 'UnitType',
        'versionDTO' => 'VersionDTO',
    ];

    public function validate()
    {
        if (\is_array($this->catalogDTOS)) {
            Model::validateArray($this->catalogDTOS);
        }
        if (null !== $this->dataDomain) {
            $this->dataDomain->validate();
        }
        if (\is_array($this->dimIds)) {
            Model::validateArray($this->dimIds);
        }
        if (null !== $this->parentAtomicIndex) {
            $this->parentAtomicIndex->validate();
        }
        if (\is_array($this->parentAtomicIndexes)) {
            Model::validateArray($this->parentAtomicIndexes);
        }
        if (\is_array($this->partitions)) {
            Model::validateArray($this->partitions);
        }
        if (\is_array($this->pathList)) {
            Model::validateArray($this->pathList);
        }
        if (null !== $this->project) {
            $this->project->validate();
        }
        if (\is_array($this->sourceMetrics)) {
            Model::validateArray($this->sourceMetrics);
        }
        if (null !== $this->statPeriod) {
            $this->statPeriod->validate();
        }
        if (null !== $this->versionDTO) {
            $this->versionDTO->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->bizOwner) {
            $res['BizOwner'] = $this->bizOwner;
        }

        if (null !== $this->bizOwnerName) {
            $res['BizOwnerName'] = $this->bizOwnerName;
        }

        if (null !== $this->catalogDTOS) {
            if (\is_array($this->catalogDTOS)) {
                $res['CatalogDTOS'] = [];
                $n1 = 0;
                foreach ($this->catalogDTOS as $item1) {
                    $res['CatalogDTOS'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->cn) {
            $res['Cn'] = $this->cn;
        }

        if (null !== $this->code) {
            $res['Code'] = $this->code;
        }

        if (null !== $this->computeType) {
            $res['ComputeType'] = $this->computeType;
        }

        if (null !== $this->constructionFlag) {
            $res['ConstructionFlag'] = $this->constructionFlag;
        }

        if (null !== $this->dataDomain) {
            $res['DataDomain'] = null !== $this->dataDomain ? $this->dataDomain->toArray($noStream) : $this->dataDomain;
        }

        if (null !== $this->dataDomainId) {
            $res['DataDomainId'] = $this->dataDomainId;
        }

        if (null !== $this->dataOwner) {
            $res['DataOwner'] = $this->dataOwner;
        }

        if (null !== $this->dataOwnerName) {
            $res['DataOwnerName'] = $this->dataOwnerName;
        }

        if (null !== $this->dataType) {
            $res['DataType'] = $this->dataType;
        }

        if (null !== $this->des) {
            $res['Des'] = $this->des;
        }

        if (null !== $this->dimIds) {
            if (\is_array($this->dimIds)) {
                $res['DimIds'] = [];
                $n1 = 0;
                foreach ($this->dimIds as $item1) {
                    $res['DimIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->dispatchFrequency) {
            $res['DispatchFrequency'] = $this->dispatchFrequency;
        }

        if (null !== $this->domainSummaryId) {
            $res['DomainSummaryId'] = $this->domainSummaryId;
        }

        if (null !== $this->domainSummaryName) {
            $res['DomainSummaryName'] = $this->domainSummaryName;
        }

        if (null !== $this->fileId) {
            $res['FileId'] = $this->fileId;
        }

        if (null !== $this->fileName) {
            $res['FileName'] = $this->fileName;
        }

        if (null !== $this->fileOwnerName) {
            $res['FileOwnerName'] = $this->fileOwnerName;
        }

        if (null !== $this->gmtCreate) {
            $res['GmtCreate'] = $this->gmtCreate;
        }

        if (null !== $this->gmtModified) {
            $res['GmtModified'] = $this->gmtModified;
        }

        if (null !== $this->granularityCn) {
            $res['GranularityCn'] = $this->granularityCn;
        }

        if (null !== $this->granularityId) {
            $res['GranularityId'] = $this->granularityId;
        }

        if (null !== $this->hasProd) {
            $res['HasProd'] = $this->hasProd;
        }

        if (null !== $this->id) {
            $res['Id'] = $this->id;
        }

        if (null !== $this->lastModifier) {
            $res['LastModifier'] = $this->lastModifier;
        }

        if (null !== $this->lastModifierName) {
            $res['LastModifierName'] = $this->lastModifierName;
        }

        if (null !== $this->lifeCycle) {
            $res['LifeCycle'] = $this->lifeCycle;
        }

        if (null !== $this->logic) {
            $res['Logic'] = $this->logic;
        }

        if (null !== $this->logicSwitch) {
            $res['LogicSwitch'] = $this->logicSwitch;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->namingMethod) {
            $res['NamingMethod'] = $this->namingMethod;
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

        if (null !== $this->parentAtomicIndex) {
            $res['ParentAtomicIndex'] = null !== $this->parentAtomicIndex ? $this->parentAtomicIndex->toArray($noStream) : $this->parentAtomicIndex;
        }

        if (null !== $this->parentAtomicIndexes) {
            if (\is_array($this->parentAtomicIndexes)) {
                $res['ParentAtomicIndexes'] = [];
                $n1 = 0;
                foreach ($this->parentAtomicIndexes as $item1) {
                    $res['ParentAtomicIndexes'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->partitions) {
            if (\is_array($this->partitions)) {
                $res['Partitions'] = [];
                $n1 = 0;
                foreach ($this->partitions as $item1) {
                    $res['Partitions'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->pathList) {
            if (\is_array($this->pathList)) {
                $res['PathList'] = [];
                $n1 = 0;
                foreach ($this->pathList as $item1) {
                    $res['PathList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->periodType) {
            $res['PeriodType'] = $this->periodType;
        }

        if (null !== $this->physicalCatalogTableName) {
            $res['PhysicalCatalogTableName'] = $this->physicalCatalogTableName;
        }

        if (null !== $this->physicalColumnDataType) {
            $res['PhysicalColumnDataType'] = $this->physicalColumnDataType;
        }

        if (null !== $this->physicalColumnDesc) {
            $res['PhysicalColumnDesc'] = $this->physicalColumnDesc;
        }

        if (null !== $this->physicalColumnExist) {
            $res['PhysicalColumnExist'] = $this->physicalColumnExist;
        }

        if (null !== $this->physicalColumnName) {
            $res['PhysicalColumnName'] = $this->physicalColumnName;
        }

        if (null !== $this->physicalTableDesc) {
            $res['PhysicalTableDesc'] = $this->physicalTableDesc;
        }

        if (null !== $this->physicalTableExist) {
            $res['PhysicalTableExist'] = $this->physicalTableExist;
        }

        if (null !== $this->physicalTableGuid) {
            $res['PhysicalTableGuid'] = $this->physicalTableGuid;
        }

        if (null !== $this->physicalTableLifeCycle) {
            $res['PhysicalTableLifeCycle'] = $this->physicalTableLifeCycle;
        }

        if (null !== $this->physicalTableName) {
            $res['PhysicalTableName'] = $this->physicalTableName;
        }

        if (null !== $this->physicalTableNodeId) {
            $res['PhysicalTableNodeId'] = $this->physicalTableNodeId;
        }

        if (null !== $this->physicalTableOwnerName) {
            $res['PhysicalTableOwnerName'] = $this->physicalTableOwnerName;
        }

        if (null !== $this->physicalTableUpdateFrequency) {
            $res['PhysicalTableUpdateFrequency'] = $this->physicalTableUpdateFrequency;
        }

        if (null !== $this->project) {
            $res['Project'] = null !== $this->project ? $this->project->toArray($noStream) : $this->project;
        }

        if (null !== $this->servitizationStatus) {
            $res['ServitizationStatus'] = $this->servitizationStatus;
        }

        if (null !== $this->sourceMetrics) {
            if (\is_array($this->sourceMetrics)) {
                $res['SourceMetrics'] = [];
                foreach ($this->sourceMetrics as $key1 => $value1) {
                    $res['SourceMetrics'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->statPeriod) {
            $res['StatPeriod'] = null !== $this->statPeriod ? $this->statPeriod->toArray($noStream) : $this->statPeriod;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->tenantId) {
            $res['TenantId'] = $this->tenantId;
        }

        if (null !== $this->unitId) {
            $res['UnitId'] = $this->unitId;
        }

        if (null !== $this->unitName) {
            $res['UnitName'] = $this->unitName;
        }

        if (null !== $this->unitSummaryId) {
            $res['UnitSummaryId'] = $this->unitSummaryId;
        }

        if (null !== $this->unitSummaryName) {
            $res['UnitSummaryName'] = $this->unitSummaryName;
        }

        if (null !== $this->unitType) {
            $res['UnitType'] = $this->unitType;
        }

        if (null !== $this->versionDTO) {
            $res['VersionDTO'] = null !== $this->versionDTO ? $this->versionDTO->toArray($noStream) : $this->versionDTO;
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
        if (isset($map['BizOwner'])) {
            $model->bizOwner = $map['BizOwner'];
        }

        if (isset($map['BizOwnerName'])) {
            $model->bizOwnerName = $map['BizOwnerName'];
        }

        if (isset($map['CatalogDTOS'])) {
            if (!empty($map['CatalogDTOS'])) {
                $model->catalogDTOS = [];
                $n1 = 0;
                foreach ($map['CatalogDTOS'] as $item1) {
                    $model->catalogDTOS[$n1] = catalogDTOS::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Cn'])) {
            $model->cn = $map['Cn'];
        }

        if (isset($map['Code'])) {
            $model->code = $map['Code'];
        }

        if (isset($map['ComputeType'])) {
            $model->computeType = $map['ComputeType'];
        }

        if (isset($map['ConstructionFlag'])) {
            $model->constructionFlag = $map['ConstructionFlag'];
        }

        if (isset($map['DataDomain'])) {
            $model->dataDomain = dataDomain::fromMap($map['DataDomain']);
        }

        if (isset($map['DataDomainId'])) {
            $model->dataDomainId = $map['DataDomainId'];
        }

        if (isset($map['DataOwner'])) {
            $model->dataOwner = $map['DataOwner'];
        }

        if (isset($map['DataOwnerName'])) {
            $model->dataOwnerName = $map['DataOwnerName'];
        }

        if (isset($map['DataType'])) {
            $model->dataType = $map['DataType'];
        }

        if (isset($map['Des'])) {
            $model->des = $map['Des'];
        }

        if (isset($map['DimIds'])) {
            if (!empty($map['DimIds'])) {
                $model->dimIds = [];
                $n1 = 0;
                foreach ($map['DimIds'] as $item1) {
                    $model->dimIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['DispatchFrequency'])) {
            $model->dispatchFrequency = $map['DispatchFrequency'];
        }

        if (isset($map['DomainSummaryId'])) {
            $model->domainSummaryId = $map['DomainSummaryId'];
        }

        if (isset($map['DomainSummaryName'])) {
            $model->domainSummaryName = $map['DomainSummaryName'];
        }

        if (isset($map['FileId'])) {
            $model->fileId = $map['FileId'];
        }

        if (isset($map['FileName'])) {
            $model->fileName = $map['FileName'];
        }

        if (isset($map['FileOwnerName'])) {
            $model->fileOwnerName = $map['FileOwnerName'];
        }

        if (isset($map['GmtCreate'])) {
            $model->gmtCreate = $map['GmtCreate'];
        }

        if (isset($map['GmtModified'])) {
            $model->gmtModified = $map['GmtModified'];
        }

        if (isset($map['GranularityCn'])) {
            $model->granularityCn = $map['GranularityCn'];
        }

        if (isset($map['GranularityId'])) {
            $model->granularityId = $map['GranularityId'];
        }

        if (isset($map['HasProd'])) {
            $model->hasProd = $map['HasProd'];
        }

        if (isset($map['Id'])) {
            $model->id = $map['Id'];
        }

        if (isset($map['LastModifier'])) {
            $model->lastModifier = $map['LastModifier'];
        }

        if (isset($map['LastModifierName'])) {
            $model->lastModifierName = $map['LastModifierName'];
        }

        if (isset($map['LifeCycle'])) {
            $model->lifeCycle = $map['LifeCycle'];
        }

        if (isset($map['Logic'])) {
            $model->logic = $map['Logic'];
        }

        if (isset($map['LogicSwitch'])) {
            $model->logicSwitch = $map['LogicSwitch'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['NamingMethod'])) {
            $model->namingMethod = $map['NamingMethod'];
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

        if (isset($map['ParentAtomicIndex'])) {
            $model->parentAtomicIndex = parentAtomicIndex::fromMap($map['ParentAtomicIndex']);
        }

        if (isset($map['ParentAtomicIndexes'])) {
            if (!empty($map['ParentAtomicIndexes'])) {
                $model->parentAtomicIndexes = [];
                $n1 = 0;
                foreach ($map['ParentAtomicIndexes'] as $item1) {
                    $model->parentAtomicIndexes[$n1] = parentAtomicIndexes::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Partitions'])) {
            if (!empty($map['Partitions'])) {
                $model->partitions = [];
                $n1 = 0;
                foreach ($map['Partitions'] as $item1) {
                    $model->partitions[$n1] = partitions::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['PathList'])) {
            if (!empty($map['PathList'])) {
                $model->pathList = [];
                $n1 = 0;
                foreach ($map['PathList'] as $item1) {
                    $model->pathList[$n1] = pathList::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['PeriodType'])) {
            $model->periodType = $map['PeriodType'];
        }

        if (isset($map['PhysicalCatalogTableName'])) {
            $model->physicalCatalogTableName = $map['PhysicalCatalogTableName'];
        }

        if (isset($map['PhysicalColumnDataType'])) {
            $model->physicalColumnDataType = $map['PhysicalColumnDataType'];
        }

        if (isset($map['PhysicalColumnDesc'])) {
            $model->physicalColumnDesc = $map['PhysicalColumnDesc'];
        }

        if (isset($map['PhysicalColumnExist'])) {
            $model->physicalColumnExist = $map['PhysicalColumnExist'];
        }

        if (isset($map['PhysicalColumnName'])) {
            $model->physicalColumnName = $map['PhysicalColumnName'];
        }

        if (isset($map['PhysicalTableDesc'])) {
            $model->physicalTableDesc = $map['PhysicalTableDesc'];
        }

        if (isset($map['PhysicalTableExist'])) {
            $model->physicalTableExist = $map['PhysicalTableExist'];
        }

        if (isset($map['PhysicalTableGuid'])) {
            $model->physicalTableGuid = $map['PhysicalTableGuid'];
        }

        if (isset($map['PhysicalTableLifeCycle'])) {
            $model->physicalTableLifeCycle = $map['PhysicalTableLifeCycle'];
        }

        if (isset($map['PhysicalTableName'])) {
            $model->physicalTableName = $map['PhysicalTableName'];
        }

        if (isset($map['PhysicalTableNodeId'])) {
            $model->physicalTableNodeId = $map['PhysicalTableNodeId'];
        }

        if (isset($map['PhysicalTableOwnerName'])) {
            $model->physicalTableOwnerName = $map['PhysicalTableOwnerName'];
        }

        if (isset($map['PhysicalTableUpdateFrequency'])) {
            $model->physicalTableUpdateFrequency = $map['PhysicalTableUpdateFrequency'];
        }

        if (isset($map['Project'])) {
            $model->project = project::fromMap($map['Project']);
        }

        if (isset($map['ServitizationStatus'])) {
            $model->servitizationStatus = $map['ServitizationStatus'];
        }

        if (isset($map['SourceMetrics'])) {
            if (!empty($map['SourceMetrics'])) {
                $model->sourceMetrics = [];
                foreach ($map['SourceMetrics'] as $key1 => $value1) {
                    $model->sourceMetrics[$key1] = $value1;
                }
            }
        }

        if (isset($map['StatPeriod'])) {
            $model->statPeriod = statPeriod::fromMap($map['StatPeriod']);
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['TenantId'])) {
            $model->tenantId = $map['TenantId'];
        }

        if (isset($map['UnitId'])) {
            $model->unitId = $map['UnitId'];
        }

        if (isset($map['UnitName'])) {
            $model->unitName = $map['UnitName'];
        }

        if (isset($map['UnitSummaryId'])) {
            $model->unitSummaryId = $map['UnitSummaryId'];
        }

        if (isset($map['UnitSummaryName'])) {
            $model->unitSummaryName = $map['UnitSummaryName'];
        }

        if (isset($map['UnitType'])) {
            $model->unitType = $map['UnitType'];
        }

        if (isset($map['VersionDTO'])) {
            $model->versionDTO = versionDTO::fromMap($map['VersionDTO']);
        }

        return $model;
    }
}
