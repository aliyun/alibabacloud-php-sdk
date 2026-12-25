<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetFactTableResponseBody\data\factTableDTO;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetFactTableResponseBody\data\factTableDTO\pkAttribute\dimRelationDTOList;

class pkAttribute extends Model
{
    /**
     * @var string
     */
    public $attributeDataType;

    /**
     * @var bool
     */
    public $attributeIsPartition;

    /**
     * @var string
     */
    public $attributeLogic;

    /**
     * @var string
     */
    public $attributeScope;

    /**
     * @var int
     */
    public $attributeSeq;

    /**
     * @var int
     */
    public $attributeType;

    /**
     * @var string
     */
    public $bizOwner;

    /**
     * @var string
     */
    public $bizOwnerName;

    /**
     * @var int
     */
    public $bizProcessId;

    /**
     * @var string
     */
    public $cn;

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
     * @var dimRelationDTOList[]
     */
    public $dimRelationDTOList;

    /**
     * @var int
     */
    public $dimensionId;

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
    public $hasChildDependence;

    /**
     * @var bool
     */
    public $hasOnline;

    /**
     * @var float
     */
    public $hotVal;

    /**
     * @var int
     */
    public $id;

    /**
     * @var bool
     */
    public $isFk;

    /**
     * @var bool
     */
    public $isNotNull;

    /**
     * @var bool
     */
    public $isPhysical;

    /**
     * @var bool
     */
    public $isPk;

    /**
     * @var bool
     */
    public $isRepeat;

    /**
     * @var bool
     */
    public $isUnique;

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
    public $modelId;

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
     * @var int
     */
    public $partitionSeq;

    /**
     * @var int
     */
    public $partitionType;

    /**
     * @var bool
     */
    public $recommend;

    /**
     * @var string
     */
    public $remark;

    /**
     * @var int
     */
    public $status;

    /**
     * @var string
     */
    public $table;

    /**
     * @var int
     */
    public $tenantId;

    /**
     * @var int
     */
    public $type;
    protected $_name = [
        'attributeDataType' => 'AttributeDataType',
        'attributeIsPartition' => 'AttributeIsPartition',
        'attributeLogic' => 'AttributeLogic',
        'attributeScope' => 'AttributeScope',
        'attributeSeq' => 'AttributeSeq',
        'attributeType' => 'AttributeType',
        'bizOwner' => 'BizOwner',
        'bizOwnerName' => 'BizOwnerName',
        'bizProcessId' => 'BizProcessId',
        'cn' => 'Cn',
        'dataOwner' => 'DataOwner',
        'dataOwnerName' => 'DataOwnerName',
        'des' => 'Des',
        'dimRelationDTOList' => 'DimRelationDTOList',
        'dimensionId' => 'DimensionId',
        'gmtCreate' => 'GmtCreate',
        'gmtModified' => 'GmtModified',
        'hasChildDependence' => 'HasChildDependence',
        'hasOnline' => 'HasOnline',
        'hotVal' => 'HotVal',
        'id' => 'Id',
        'isFk' => 'IsFk',
        'isNotNull' => 'IsNotNull',
        'isPhysical' => 'IsPhysical',
        'isPk' => 'IsPk',
        'isRepeat' => 'IsRepeat',
        'isUnique' => 'IsUnique',
        'lastModifier' => 'LastModifier',
        'lastModifierName' => 'LastModifierName',
        'modelId' => 'ModelId',
        'name' => 'Name',
        'opsOwner' => 'OpsOwner',
        'opsOwnerName' => 'OpsOwnerName',
        'owner' => 'Owner',
        'ownerName' => 'OwnerName',
        'partitionSeq' => 'PartitionSeq',
        'partitionType' => 'PartitionType',
        'recommend' => 'Recommend',
        'remark' => 'Remark',
        'status' => 'Status',
        'table' => 'Table',
        'tenantId' => 'TenantId',
        'type' => 'Type',
    ];

    public function validate()
    {
        if (\is_array($this->dimRelationDTOList)) {
            Model::validateArray($this->dimRelationDTOList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->attributeDataType) {
            $res['AttributeDataType'] = $this->attributeDataType;
        }

        if (null !== $this->attributeIsPartition) {
            $res['AttributeIsPartition'] = $this->attributeIsPartition;
        }

        if (null !== $this->attributeLogic) {
            $res['AttributeLogic'] = $this->attributeLogic;
        }

        if (null !== $this->attributeScope) {
            $res['AttributeScope'] = $this->attributeScope;
        }

        if (null !== $this->attributeSeq) {
            $res['AttributeSeq'] = $this->attributeSeq;
        }

        if (null !== $this->attributeType) {
            $res['AttributeType'] = $this->attributeType;
        }

        if (null !== $this->bizOwner) {
            $res['BizOwner'] = $this->bizOwner;
        }

        if (null !== $this->bizOwnerName) {
            $res['BizOwnerName'] = $this->bizOwnerName;
        }

        if (null !== $this->bizProcessId) {
            $res['BizProcessId'] = $this->bizProcessId;
        }

        if (null !== $this->cn) {
            $res['Cn'] = $this->cn;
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

        if (null !== $this->dimRelationDTOList) {
            if (\is_array($this->dimRelationDTOList)) {
                $res['DimRelationDTOList'] = [];
                $n1 = 0;
                foreach ($this->dimRelationDTOList as $item1) {
                    $res['DimRelationDTOList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->dimensionId) {
            $res['DimensionId'] = $this->dimensionId;
        }

        if (null !== $this->gmtCreate) {
            $res['GmtCreate'] = $this->gmtCreate;
        }

        if (null !== $this->gmtModified) {
            $res['GmtModified'] = $this->gmtModified;
        }

        if (null !== $this->hasChildDependence) {
            $res['HasChildDependence'] = $this->hasChildDependence;
        }

        if (null !== $this->hasOnline) {
            $res['HasOnline'] = $this->hasOnline;
        }

        if (null !== $this->hotVal) {
            $res['HotVal'] = $this->hotVal;
        }

        if (null !== $this->id) {
            $res['Id'] = $this->id;
        }

        if (null !== $this->isFk) {
            $res['IsFk'] = $this->isFk;
        }

        if (null !== $this->isNotNull) {
            $res['IsNotNull'] = $this->isNotNull;
        }

        if (null !== $this->isPhysical) {
            $res['IsPhysical'] = $this->isPhysical;
        }

        if (null !== $this->isPk) {
            $res['IsPk'] = $this->isPk;
        }

        if (null !== $this->isRepeat) {
            $res['IsRepeat'] = $this->isRepeat;
        }

        if (null !== $this->isUnique) {
            $res['IsUnique'] = $this->isUnique;
        }

        if (null !== $this->lastModifier) {
            $res['LastModifier'] = $this->lastModifier;
        }

        if (null !== $this->lastModifierName) {
            $res['LastModifierName'] = $this->lastModifierName;
        }

        if (null !== $this->modelId) {
            $res['ModelId'] = $this->modelId;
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

        if (null !== $this->partitionSeq) {
            $res['PartitionSeq'] = $this->partitionSeq;
        }

        if (null !== $this->partitionType) {
            $res['PartitionType'] = $this->partitionType;
        }

        if (null !== $this->recommend) {
            $res['Recommend'] = $this->recommend;
        }

        if (null !== $this->remark) {
            $res['Remark'] = $this->remark;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->table) {
            $res['Table'] = $this->table;
        }

        if (null !== $this->tenantId) {
            $res['TenantId'] = $this->tenantId;
        }

        if (null !== $this->type) {
            $res['Type'] = $this->type;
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
        if (isset($map['AttributeDataType'])) {
            $model->attributeDataType = $map['AttributeDataType'];
        }

        if (isset($map['AttributeIsPartition'])) {
            $model->attributeIsPartition = $map['AttributeIsPartition'];
        }

        if (isset($map['AttributeLogic'])) {
            $model->attributeLogic = $map['AttributeLogic'];
        }

        if (isset($map['AttributeScope'])) {
            $model->attributeScope = $map['AttributeScope'];
        }

        if (isset($map['AttributeSeq'])) {
            $model->attributeSeq = $map['AttributeSeq'];
        }

        if (isset($map['AttributeType'])) {
            $model->attributeType = $map['AttributeType'];
        }

        if (isset($map['BizOwner'])) {
            $model->bizOwner = $map['BizOwner'];
        }

        if (isset($map['BizOwnerName'])) {
            $model->bizOwnerName = $map['BizOwnerName'];
        }

        if (isset($map['BizProcessId'])) {
            $model->bizProcessId = $map['BizProcessId'];
        }

        if (isset($map['Cn'])) {
            $model->cn = $map['Cn'];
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

        if (isset($map['DimRelationDTOList'])) {
            if (!empty($map['DimRelationDTOList'])) {
                $model->dimRelationDTOList = [];
                $n1 = 0;
                foreach ($map['DimRelationDTOList'] as $item1) {
                    $model->dimRelationDTOList[$n1] = dimRelationDTOList::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['DimensionId'])) {
            $model->dimensionId = $map['DimensionId'];
        }

        if (isset($map['GmtCreate'])) {
            $model->gmtCreate = $map['GmtCreate'];
        }

        if (isset($map['GmtModified'])) {
            $model->gmtModified = $map['GmtModified'];
        }

        if (isset($map['HasChildDependence'])) {
            $model->hasChildDependence = $map['HasChildDependence'];
        }

        if (isset($map['HasOnline'])) {
            $model->hasOnline = $map['HasOnline'];
        }

        if (isset($map['HotVal'])) {
            $model->hotVal = $map['HotVal'];
        }

        if (isset($map['Id'])) {
            $model->id = $map['Id'];
        }

        if (isset($map['IsFk'])) {
            $model->isFk = $map['IsFk'];
        }

        if (isset($map['IsNotNull'])) {
            $model->isNotNull = $map['IsNotNull'];
        }

        if (isset($map['IsPhysical'])) {
            $model->isPhysical = $map['IsPhysical'];
        }

        if (isset($map['IsPk'])) {
            $model->isPk = $map['IsPk'];
        }

        if (isset($map['IsRepeat'])) {
            $model->isRepeat = $map['IsRepeat'];
        }

        if (isset($map['IsUnique'])) {
            $model->isUnique = $map['IsUnique'];
        }

        if (isset($map['LastModifier'])) {
            $model->lastModifier = $map['LastModifier'];
        }

        if (isset($map['LastModifierName'])) {
            $model->lastModifierName = $map['LastModifierName'];
        }

        if (isset($map['ModelId'])) {
            $model->modelId = $map['ModelId'];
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

        if (isset($map['PartitionSeq'])) {
            $model->partitionSeq = $map['PartitionSeq'];
        }

        if (isset($map['PartitionType'])) {
            $model->partitionType = $map['PartitionType'];
        }

        if (isset($map['Recommend'])) {
            $model->recommend = $map['Recommend'];
        }

        if (isset($map['Remark'])) {
            $model->remark = $map['Remark'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['Table'])) {
            $model->table = $map['Table'];
        }

        if (isset($map['TenantId'])) {
            $model->tenantId = $map['TenantId'];
        }

        if (isset($map['Type'])) {
            $model->type = $map['Type'];
        }

        return $model;
    }
}
