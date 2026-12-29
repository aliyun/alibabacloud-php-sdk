<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dms\V20250414\Models\ListAgenticGlobalSqlExecutionHistoriesResponseBody\data\protectedObjects;

use AlibabaCloud\Dara\Model;

class columns extends Model
{
    /**
     * @var string
     */
    public $appliedMaskAlgoId;

    /**
     * @var string
     */
    public $appliedMaskAlgoName;

    /**
     * @var mixed[]
     */
    public $appliedMaskFuncParams;

    /**
     * @var string
     */
    public $appliedMode;

    /**
     * @var string
     */
    public $appliedReason;

    /**
     * @var string
     */
    public $catalogUuid;

    /**
     * @var string
     */
    public $columnName;

    /**
     * @var string
     */
    public $databaseUuid;

    /**
     * @var bool
     */
    public $hasWritePermission;

    /**
     * @var string
     */
    public $tableName;

    /**
     * @var string
     */
    public $unauthorizedMaskAlgoId;

    /**
     * @var string
     */
    public $unauthorizedMaskAlgoName;
    protected $_name = [
        'appliedMaskAlgoId' => 'AppliedMaskAlgoId',
        'appliedMaskAlgoName' => 'AppliedMaskAlgoName',
        'appliedMaskFuncParams' => 'AppliedMaskFuncParams',
        'appliedMode' => 'AppliedMode',
        'appliedReason' => 'AppliedReason',
        'catalogUuid' => 'CatalogUuid',
        'columnName' => 'ColumnName',
        'databaseUuid' => 'DatabaseUuid',
        'hasWritePermission' => 'HasWritePermission',
        'tableName' => 'TableName',
        'unauthorizedMaskAlgoId' => 'UnauthorizedMaskAlgoId',
        'unauthorizedMaskAlgoName' => 'UnauthorizedMaskAlgoName',
    ];

    public function validate()
    {
        if (\is_array($this->appliedMaskFuncParams)) {
            Model::validateArray($this->appliedMaskFuncParams);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->appliedMaskAlgoId) {
            $res['AppliedMaskAlgoId'] = $this->appliedMaskAlgoId;
        }

        if (null !== $this->appliedMaskAlgoName) {
            $res['AppliedMaskAlgoName'] = $this->appliedMaskAlgoName;
        }

        if (null !== $this->appliedMaskFuncParams) {
            if (\is_array($this->appliedMaskFuncParams)) {
                $res['AppliedMaskFuncParams'] = [];
                foreach ($this->appliedMaskFuncParams as $key1 => $value1) {
                    $res['AppliedMaskFuncParams'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->appliedMode) {
            $res['AppliedMode'] = $this->appliedMode;
        }

        if (null !== $this->appliedReason) {
            $res['AppliedReason'] = $this->appliedReason;
        }

        if (null !== $this->catalogUuid) {
            $res['CatalogUuid'] = $this->catalogUuid;
        }

        if (null !== $this->columnName) {
            $res['ColumnName'] = $this->columnName;
        }

        if (null !== $this->databaseUuid) {
            $res['DatabaseUuid'] = $this->databaseUuid;
        }

        if (null !== $this->hasWritePermission) {
            $res['HasWritePermission'] = $this->hasWritePermission;
        }

        if (null !== $this->tableName) {
            $res['TableName'] = $this->tableName;
        }

        if (null !== $this->unauthorizedMaskAlgoId) {
            $res['UnauthorizedMaskAlgoId'] = $this->unauthorizedMaskAlgoId;
        }

        if (null !== $this->unauthorizedMaskAlgoName) {
            $res['UnauthorizedMaskAlgoName'] = $this->unauthorizedMaskAlgoName;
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
        if (isset($map['AppliedMaskAlgoId'])) {
            $model->appliedMaskAlgoId = $map['AppliedMaskAlgoId'];
        }

        if (isset($map['AppliedMaskAlgoName'])) {
            $model->appliedMaskAlgoName = $map['AppliedMaskAlgoName'];
        }

        if (isset($map['AppliedMaskFuncParams'])) {
            if (!empty($map['AppliedMaskFuncParams'])) {
                $model->appliedMaskFuncParams = [];
                foreach ($map['AppliedMaskFuncParams'] as $key1 => $value1) {
                    $model->appliedMaskFuncParams[$key1] = $value1;
                }
            }
        }

        if (isset($map['AppliedMode'])) {
            $model->appliedMode = $map['AppliedMode'];
        }

        if (isset($map['AppliedReason'])) {
            $model->appliedReason = $map['AppliedReason'];
        }

        if (isset($map['CatalogUuid'])) {
            $model->catalogUuid = $map['CatalogUuid'];
        }

        if (isset($map['ColumnName'])) {
            $model->columnName = $map['ColumnName'];
        }

        if (isset($map['DatabaseUuid'])) {
            $model->databaseUuid = $map['DatabaseUuid'];
        }

        if (isset($map['HasWritePermission'])) {
            $model->hasWritePermission = $map['HasWritePermission'];
        }

        if (isset($map['TableName'])) {
            $model->tableName = $map['TableName'];
        }

        if (isset($map['UnauthorizedMaskAlgoId'])) {
            $model->unauthorizedMaskAlgoId = $map['UnauthorizedMaskAlgoId'];
        }

        if (isset($map['UnauthorizedMaskAlgoName'])) {
            $model->unauthorizedMaskAlgoName = $map['UnauthorizedMaskAlgoName'];
        }

        return $model;
    }
}
