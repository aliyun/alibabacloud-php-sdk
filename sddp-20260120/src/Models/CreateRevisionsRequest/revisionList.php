<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sddp\V20260120\Models\CreateRevisionsRequest;

use AlibabaCloud\Dara\Model;

class revisionList extends Model
{
    /**
     * @var string
     */
    public $columnName;

    /**
     * @var string
     */
    public $dataAssetSourceId;

    /**
     * @var string
     */
    public $dataSourceName;

    /**
     * @var string
     */
    public $instanceId;

    /**
     * @var string
     */
    public $productCode;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var int
     */
    public $revisionRiskLevelId;

    /**
     * @var int
     */
    public $revisionRuleId;

    /**
     * @var string
     */
    public $tableName;

    /**
     * @var int
     */
    public $taskId;

    /**
     * @var int
     */
    public $templateId;
    protected $_name = [
        'columnName' => 'ColumnName',
        'dataAssetSourceId' => 'DataAssetSourceId',
        'dataSourceName' => 'DataSourceName',
        'instanceId' => 'InstanceId',
        'productCode' => 'ProductCode',
        'regionId' => 'RegionId',
        'revisionRiskLevelId' => 'RevisionRiskLevelId',
        'revisionRuleId' => 'RevisionRuleId',
        'tableName' => 'TableName',
        'taskId' => 'TaskId',
        'templateId' => 'TemplateId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->columnName) {
            $res['ColumnName'] = $this->columnName;
        }

        if (null !== $this->dataAssetSourceId) {
            $res['DataAssetSourceId'] = $this->dataAssetSourceId;
        }

        if (null !== $this->dataSourceName) {
            $res['DataSourceName'] = $this->dataSourceName;
        }

        if (null !== $this->instanceId) {
            $res['InstanceId'] = $this->instanceId;
        }

        if (null !== $this->productCode) {
            $res['ProductCode'] = $this->productCode;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->revisionRiskLevelId) {
            $res['RevisionRiskLevelId'] = $this->revisionRiskLevelId;
        }

        if (null !== $this->revisionRuleId) {
            $res['RevisionRuleId'] = $this->revisionRuleId;
        }

        if (null !== $this->tableName) {
            $res['TableName'] = $this->tableName;
        }

        if (null !== $this->taskId) {
            $res['TaskId'] = $this->taskId;
        }

        if (null !== $this->templateId) {
            $res['TemplateId'] = $this->templateId;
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
        if (isset($map['ColumnName'])) {
            $model->columnName = $map['ColumnName'];
        }

        if (isset($map['DataAssetSourceId'])) {
            $model->dataAssetSourceId = $map['DataAssetSourceId'];
        }

        if (isset($map['DataSourceName'])) {
            $model->dataSourceName = $map['DataSourceName'];
        }

        if (isset($map['InstanceId'])) {
            $model->instanceId = $map['InstanceId'];
        }

        if (isset($map['ProductCode'])) {
            $model->productCode = $map['ProductCode'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['RevisionRiskLevelId'])) {
            $model->revisionRiskLevelId = $map['RevisionRiskLevelId'];
        }

        if (isset($map['RevisionRuleId'])) {
            $model->revisionRuleId = $map['RevisionRuleId'];
        }

        if (isset($map['TableName'])) {
            $model->tableName = $map['TableName'];
        }

        if (isset($map['TaskId'])) {
            $model->taskId = $map['TaskId'];
        }

        if (isset($map['TemplateId'])) {
            $model->templateId = $map['TemplateId'];
        }

        return $model;
    }
}
