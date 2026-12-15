<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\DlfNext\V20250310\Models;

use AlibabaCloud\Dara\Model;

class CleanRoomAssetSpec extends Model
{
    /**
     * @var string
     */
    public $alias;

    /**
     * @var bool
     */
    public $allColumns;

    /**
     * @var string
     */
    public $assetType;

    /**
     * @var string
     */
    public $catalogId;

    /**
     * @var string[]
     */
    public $columns;

    /**
     * @var string
     */
    public $dataLevel;

    /**
     * @var string
     */
    public $databaseName;

    /**
     * @var string
     */
    public $tableName;
    protected $_name = [
        'alias' => 'alias',
        'allColumns' => 'allColumns',
        'assetType' => 'assetType',
        'catalogId' => 'catalogId',
        'columns' => 'columns',
        'dataLevel' => 'dataLevel',
        'databaseName' => 'databaseName',
        'tableName' => 'tableName',
    ];

    public function validate()
    {
        if (\is_array($this->columns)) {
            Model::validateArray($this->columns);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->alias) {
            $res['alias'] = $this->alias;
        }

        if (null !== $this->allColumns) {
            $res['allColumns'] = $this->allColumns;
        }

        if (null !== $this->assetType) {
            $res['assetType'] = $this->assetType;
        }

        if (null !== $this->catalogId) {
            $res['catalogId'] = $this->catalogId;
        }

        if (null !== $this->columns) {
            if (\is_array($this->columns)) {
                $res['columns'] = [];
                $n1 = 0;
                foreach ($this->columns as $item1) {
                    $res['columns'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->dataLevel) {
            $res['dataLevel'] = $this->dataLevel;
        }

        if (null !== $this->databaseName) {
            $res['databaseName'] = $this->databaseName;
        }

        if (null !== $this->tableName) {
            $res['tableName'] = $this->tableName;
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
        if (isset($map['alias'])) {
            $model->alias = $map['alias'];
        }

        if (isset($map['allColumns'])) {
            $model->allColumns = $map['allColumns'];
        }

        if (isset($map['assetType'])) {
            $model->assetType = $map['assetType'];
        }

        if (isset($map['catalogId'])) {
            $model->catalogId = $map['catalogId'];
        }

        if (isset($map['columns'])) {
            if (!empty($map['columns'])) {
                $model->columns = [];
                $n1 = 0;
                foreach ($map['columns'] as $item1) {
                    $model->columns[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['dataLevel'])) {
            $model->dataLevel = $map['dataLevel'];
        }

        if (isset($map['databaseName'])) {
            $model->databaseName = $map['databaseName'];
        }

        if (isset($map['tableName'])) {
            $model->tableName = $map['tableName'];
        }

        return $model;
    }
}
