<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetDimTableResponseBody\data\dimDTO;

use AlibabaCloud\Dara\Model;

class levelConfig extends Model
{
    /**
     * @var string
     */
    public $childFieldName;

    /**
     * @var string
     */
    public $cn;

    /**
     * @var string
     */
    public $des;

    /**
     * @var int[]
     */
    public $dimensionList;

    /**
     * @var string
     */
    public $emptyLevelDefaultValue;

    /**
     * @var string
     */
    public $filterCondition;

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
    public $hasLeaf;

    /**
     * @var int
     */
    public $id;

    /**
     * @var string
     */
    public $lastModifier;

    /**
     * @var int
     */
    public $maxLevel;

    /**
     * @var string
     */
    public $midTableName;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $namingFieldCn;

    /**
     * @var string
     */
    public $namingFieldName;

    /**
     * @var string
     */
    public $owner;

    /**
     * @var string
     */
    public $parentFieldName;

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
    public $rootCondition;

    /**
     * @var string
     */
    public $sourcePk;

    /**
     * @var string
     */
    public $sourcePkCn;

    /**
     * @var string
     */
    public $sourcePkDataType;

    /**
     * @var string
     */
    public $sourceTableName;

    /**
     * @var int
     */
    public $status;

    /**
     * @var int
     */
    public $tenantId;
    protected $_name = [
        'childFieldName' => 'ChildFieldName',
        'cn' => 'Cn',
        'des' => 'Des',
        'dimensionList' => 'DimensionList',
        'emptyLevelDefaultValue' => 'EmptyLevelDefaultValue',
        'filterCondition' => 'FilterCondition',
        'gmtCreate' => 'GmtCreate',
        'gmtModified' => 'GmtModified',
        'hasLeaf' => 'HasLeaf',
        'id' => 'Id',
        'lastModifier' => 'LastModifier',
        'maxLevel' => 'MaxLevel',
        'midTableName' => 'MidTableName',
        'name' => 'Name',
        'namingFieldCn' => 'NamingFieldCn',
        'namingFieldName' => 'NamingFieldName',
        'owner' => 'Owner',
        'parentFieldName' => 'ParentFieldName',
        'projectId' => 'ProjectId',
        'projectName' => 'ProjectName',
        'rootCondition' => 'RootCondition',
        'sourcePk' => 'SourcePk',
        'sourcePkCn' => 'SourcePkCn',
        'sourcePkDataType' => 'SourcePkDataType',
        'sourceTableName' => 'SourceTableName',
        'status' => 'Status',
        'tenantId' => 'TenantId',
    ];

    public function validate()
    {
        if (\is_array($this->dimensionList)) {
            Model::validateArray($this->dimensionList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->childFieldName) {
            $res['ChildFieldName'] = $this->childFieldName;
        }

        if (null !== $this->cn) {
            $res['Cn'] = $this->cn;
        }

        if (null !== $this->des) {
            $res['Des'] = $this->des;
        }

        if (null !== $this->dimensionList) {
            if (\is_array($this->dimensionList)) {
                $res['DimensionList'] = [];
                $n1 = 0;
                foreach ($this->dimensionList as $item1) {
                    $res['DimensionList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->emptyLevelDefaultValue) {
            $res['EmptyLevelDefaultValue'] = $this->emptyLevelDefaultValue;
        }

        if (null !== $this->filterCondition) {
            $res['FilterCondition'] = $this->filterCondition;
        }

        if (null !== $this->gmtCreate) {
            $res['GmtCreate'] = $this->gmtCreate;
        }

        if (null !== $this->gmtModified) {
            $res['GmtModified'] = $this->gmtModified;
        }

        if (null !== $this->hasLeaf) {
            $res['HasLeaf'] = $this->hasLeaf;
        }

        if (null !== $this->id) {
            $res['Id'] = $this->id;
        }

        if (null !== $this->lastModifier) {
            $res['LastModifier'] = $this->lastModifier;
        }

        if (null !== $this->maxLevel) {
            $res['MaxLevel'] = $this->maxLevel;
        }

        if (null !== $this->midTableName) {
            $res['MidTableName'] = $this->midTableName;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->namingFieldCn) {
            $res['NamingFieldCn'] = $this->namingFieldCn;
        }

        if (null !== $this->namingFieldName) {
            $res['NamingFieldName'] = $this->namingFieldName;
        }

        if (null !== $this->owner) {
            $res['Owner'] = $this->owner;
        }

        if (null !== $this->parentFieldName) {
            $res['ParentFieldName'] = $this->parentFieldName;
        }

        if (null !== $this->projectId) {
            $res['ProjectId'] = $this->projectId;
        }

        if (null !== $this->projectName) {
            $res['ProjectName'] = $this->projectName;
        }

        if (null !== $this->rootCondition) {
            $res['RootCondition'] = $this->rootCondition;
        }

        if (null !== $this->sourcePk) {
            $res['SourcePk'] = $this->sourcePk;
        }

        if (null !== $this->sourcePkCn) {
            $res['SourcePkCn'] = $this->sourcePkCn;
        }

        if (null !== $this->sourcePkDataType) {
            $res['SourcePkDataType'] = $this->sourcePkDataType;
        }

        if (null !== $this->sourceTableName) {
            $res['SourceTableName'] = $this->sourceTableName;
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
        if (isset($map['ChildFieldName'])) {
            $model->childFieldName = $map['ChildFieldName'];
        }

        if (isset($map['Cn'])) {
            $model->cn = $map['Cn'];
        }

        if (isset($map['Des'])) {
            $model->des = $map['Des'];
        }

        if (isset($map['DimensionList'])) {
            if (!empty($map['DimensionList'])) {
                $model->dimensionList = [];
                $n1 = 0;
                foreach ($map['DimensionList'] as $item1) {
                    $model->dimensionList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['EmptyLevelDefaultValue'])) {
            $model->emptyLevelDefaultValue = $map['EmptyLevelDefaultValue'];
        }

        if (isset($map['FilterCondition'])) {
            $model->filterCondition = $map['FilterCondition'];
        }

        if (isset($map['GmtCreate'])) {
            $model->gmtCreate = $map['GmtCreate'];
        }

        if (isset($map['GmtModified'])) {
            $model->gmtModified = $map['GmtModified'];
        }

        if (isset($map['HasLeaf'])) {
            $model->hasLeaf = $map['HasLeaf'];
        }

        if (isset($map['Id'])) {
            $model->id = $map['Id'];
        }

        if (isset($map['LastModifier'])) {
            $model->lastModifier = $map['LastModifier'];
        }

        if (isset($map['MaxLevel'])) {
            $model->maxLevel = $map['MaxLevel'];
        }

        if (isset($map['MidTableName'])) {
            $model->midTableName = $map['MidTableName'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['NamingFieldCn'])) {
            $model->namingFieldCn = $map['NamingFieldCn'];
        }

        if (isset($map['NamingFieldName'])) {
            $model->namingFieldName = $map['NamingFieldName'];
        }

        if (isset($map['Owner'])) {
            $model->owner = $map['Owner'];
        }

        if (isset($map['ParentFieldName'])) {
            $model->parentFieldName = $map['ParentFieldName'];
        }

        if (isset($map['ProjectId'])) {
            $model->projectId = $map['ProjectId'];
        }

        if (isset($map['ProjectName'])) {
            $model->projectName = $map['ProjectName'];
        }

        if (isset($map['RootCondition'])) {
            $model->rootCondition = $map['RootCondition'];
        }

        if (isset($map['SourcePk'])) {
            $model->sourcePk = $map['SourcePk'];
        }

        if (isset($map['SourcePkCn'])) {
            $model->sourcePkCn = $map['SourcePkCn'];
        }

        if (isset($map['SourcePkDataType'])) {
            $model->sourcePkDataType = $map['SourcePkDataType'];
        }

        if (isset($map['SourceTableName'])) {
            $model->sourceTableName = $map['SourceTableName'];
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
