<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetBizConditionVersionResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetBizConditionVersionResponseBody\data\bizConditionLogics;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetBizConditionVersionResponseBody\data\bizEntity;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetBizConditionVersionResponseBody\data\dataDomain;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetBizConditionVersionResponseBody\data\versionDTO;

class data extends Model
{
    /**
     * @var string
     */
    public $adjunctWordLogic;

    /**
     * @var bizConditionLogics[]
     */
    public $bizConditionLogics;

    /**
     * @var int
     */
    public $bizConditionType;

    /**
     * @var bizEntity
     */
    public $bizEntity;

    /**
     * @var int
     */
    public $bizEntityId;

    /**
     * @var int
     */
    public $bizEntityType;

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
    public $cn;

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
     * @var bool
     */
    public $logicSwitch;

    /**
     * @var int
     */
    public $modelId;

    /**
     * @var string
     */
    public $modelType;

    /**
     * @var string
     */
    public $name;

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
    public $sourceModelProjectId;

    /**
     * @var string
     */
    public $sourcePathAttribute;

    /**
     * @var int
     */
    public $status;

    /**
     * @var int
     */
    public $tenantId;

    /**
     * @var string[]
     */
    public $usedAttributes;

    /**
     * @var string[]
     */
    public $usedFields;

    /**
     * @var versionDTO
     */
    public $versionDTO;
    protected $_name = [
        'adjunctWordLogic' => 'AdjunctWordLogic',
        'bizConditionLogics' => 'BizConditionLogics',
        'bizConditionType' => 'BizConditionType',
        'bizEntity' => 'BizEntity',
        'bizEntityId' => 'BizEntityId',
        'bizEntityType' => 'BizEntityType',
        'bizOwner' => 'BizOwner',
        'bizOwnerName' => 'BizOwnerName',
        'bizUnitCn' => 'BizUnitCn',
        'bizUnitId' => 'BizUnitId',
        'cn' => 'Cn',
        'dataDomain' => 'DataDomain',
        'dataOwner' => 'DataOwner',
        'dataOwnerName' => 'DataOwnerName',
        'des' => 'Des',
        'gmtCreate' => 'GmtCreate',
        'gmtModified' => 'GmtModified',
        'id' => 'Id',
        'lastModifier' => 'LastModifier',
        'lastModifierName' => 'LastModifierName',
        'logicSwitch' => 'LogicSwitch',
        'modelId' => 'ModelId',
        'modelType' => 'ModelType',
        'name' => 'Name',
        'opsOwner' => 'OpsOwner',
        'opsOwnerName' => 'OpsOwnerName',
        'owner' => 'Owner',
        'ownerName' => 'OwnerName',
        'projectCn' => 'ProjectCn',
        'projectId' => 'ProjectId',
        'projectName' => 'ProjectName',
        'sourceModelProjectId' => 'SourceModelProjectId',
        'sourcePathAttribute' => 'SourcePathAttribute',
        'status' => 'Status',
        'tenantId' => 'TenantId',
        'usedAttributes' => 'UsedAttributes',
        'usedFields' => 'UsedFields',
        'versionDTO' => 'VersionDTO',
    ];

    public function validate()
    {
        if (\is_array($this->bizConditionLogics)) {
            Model::validateArray($this->bizConditionLogics);
        }
        if (null !== $this->bizEntity) {
            $this->bizEntity->validate();
        }
        if (null !== $this->dataDomain) {
            $this->dataDomain->validate();
        }
        if (\is_array($this->usedAttributes)) {
            Model::validateArray($this->usedAttributes);
        }
        if (\is_array($this->usedFields)) {
            Model::validateArray($this->usedFields);
        }
        if (null !== $this->versionDTO) {
            $this->versionDTO->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->adjunctWordLogic) {
            $res['AdjunctWordLogic'] = $this->adjunctWordLogic;
        }

        if (null !== $this->bizConditionLogics) {
            if (\is_array($this->bizConditionLogics)) {
                $res['BizConditionLogics'] = [];
                $n1 = 0;
                foreach ($this->bizConditionLogics as $item1) {
                    $res['BizConditionLogics'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->bizConditionType) {
            $res['BizConditionType'] = $this->bizConditionType;
        }

        if (null !== $this->bizEntity) {
            $res['BizEntity'] = null !== $this->bizEntity ? $this->bizEntity->toArray($noStream) : $this->bizEntity;
        }

        if (null !== $this->bizEntityId) {
            $res['BizEntityId'] = $this->bizEntityId;
        }

        if (null !== $this->bizEntityType) {
            $res['BizEntityType'] = $this->bizEntityType;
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

        if (null !== $this->cn) {
            $res['Cn'] = $this->cn;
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

        if (null !== $this->des) {
            $res['Des'] = $this->des;
        }

        if (null !== $this->gmtCreate) {
            $res['GmtCreate'] = $this->gmtCreate;
        }

        if (null !== $this->gmtModified) {
            $res['GmtModified'] = $this->gmtModified;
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

        if (null !== $this->logicSwitch) {
            $res['LogicSwitch'] = $this->logicSwitch;
        }

        if (null !== $this->modelId) {
            $res['ModelId'] = $this->modelId;
        }

        if (null !== $this->modelType) {
            $res['ModelType'] = $this->modelType;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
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

        if (null !== $this->projectCn) {
            $res['ProjectCn'] = $this->projectCn;
        }

        if (null !== $this->projectId) {
            $res['ProjectId'] = $this->projectId;
        }

        if (null !== $this->projectName) {
            $res['ProjectName'] = $this->projectName;
        }

        if (null !== $this->sourceModelProjectId) {
            $res['SourceModelProjectId'] = $this->sourceModelProjectId;
        }

        if (null !== $this->sourcePathAttribute) {
            $res['SourcePathAttribute'] = $this->sourcePathAttribute;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->tenantId) {
            $res['TenantId'] = $this->tenantId;
        }

        if (null !== $this->usedAttributes) {
            if (\is_array($this->usedAttributes)) {
                $res['UsedAttributes'] = [];
                $n1 = 0;
                foreach ($this->usedAttributes as $item1) {
                    $res['UsedAttributes'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->usedFields) {
            if (\is_array($this->usedFields)) {
                $res['UsedFields'] = [];
                $n1 = 0;
                foreach ($this->usedFields as $item1) {
                    $res['UsedFields'][$n1] = $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['AdjunctWordLogic'])) {
            $model->adjunctWordLogic = $map['AdjunctWordLogic'];
        }

        if (isset($map['BizConditionLogics'])) {
            if (!empty($map['BizConditionLogics'])) {
                $model->bizConditionLogics = [];
                $n1 = 0;
                foreach ($map['BizConditionLogics'] as $item1) {
                    $model->bizConditionLogics[$n1] = bizConditionLogics::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['BizConditionType'])) {
            $model->bizConditionType = $map['BizConditionType'];
        }

        if (isset($map['BizEntity'])) {
            $model->bizEntity = bizEntity::fromMap($map['BizEntity']);
        }

        if (isset($map['BizEntityId'])) {
            $model->bizEntityId = $map['BizEntityId'];
        }

        if (isset($map['BizEntityType'])) {
            $model->bizEntityType = $map['BizEntityType'];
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

        if (isset($map['Cn'])) {
            $model->cn = $map['Cn'];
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

        if (isset($map['Des'])) {
            $model->des = $map['Des'];
        }

        if (isset($map['GmtCreate'])) {
            $model->gmtCreate = $map['GmtCreate'];
        }

        if (isset($map['GmtModified'])) {
            $model->gmtModified = $map['GmtModified'];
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

        if (isset($map['LogicSwitch'])) {
            $model->logicSwitch = $map['LogicSwitch'];
        }

        if (isset($map['ModelId'])) {
            $model->modelId = $map['ModelId'];
        }

        if (isset($map['ModelType'])) {
            $model->modelType = $map['ModelType'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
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

        if (isset($map['ProjectCn'])) {
            $model->projectCn = $map['ProjectCn'];
        }

        if (isset($map['ProjectId'])) {
            $model->projectId = $map['ProjectId'];
        }

        if (isset($map['ProjectName'])) {
            $model->projectName = $map['ProjectName'];
        }

        if (isset($map['SourceModelProjectId'])) {
            $model->sourceModelProjectId = $map['SourceModelProjectId'];
        }

        if (isset($map['SourcePathAttribute'])) {
            $model->sourcePathAttribute = $map['SourcePathAttribute'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['TenantId'])) {
            $model->tenantId = $map['TenantId'];
        }

        if (isset($map['UsedAttributes'])) {
            if (!empty($map['UsedAttributes'])) {
                $model->usedAttributes = [];
                $n1 = 0;
                foreach ($map['UsedAttributes'] as $item1) {
                    $model->usedAttributes[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['UsedFields'])) {
            if (!empty($map['UsedFields'])) {
                $model->usedFields = [];
                $n1 = 0;
                foreach ($map['UsedFields'] as $item1) {
                    $model->usedFields[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['VersionDTO'])) {
            $model->versionDTO = versionDTO::fromMap($map['VersionDTO']);
        }

        return $model;
    }
}
