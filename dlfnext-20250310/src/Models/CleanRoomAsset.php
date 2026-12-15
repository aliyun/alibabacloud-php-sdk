<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\DlfNext\V20250310\Models;

use AlibabaCloud\Dara\Model;

class CleanRoomAsset extends Model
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
    public $assetId;

    /**
     * @var string
     */
    public $assetType;

    /**
     * @var int
     */
    public $assetVersion;

    /**
     * @var string
     */
    public $cleanRoomId;

    /**
     * @var CleanRoomAssetColumn[]
     */
    public $columns;

    /**
     * @var int
     */
    public $createdAt;

    /**
     * @var string
     */
    public $createdBy;

    /**
     * @var string
     */
    public $dataLevel;

    /**
     * @var string
     */
    public $ownerAlias;

    /**
     * @var string
     */
    public $sourceCatalogId;

    /**
     * @var string
     */
    public $sourceDatabaseName;

    /**
     * @var string
     */
    public $sourceTableName;

    /**
     * @var string
     */
    public $status;

    /**
     * @var int
     */
    public $updatedAt;

    /**
     * @var string
     */
    public $updatedBy;
    protected $_name = [
        'alias' => 'alias',
        'allColumns' => 'allColumns',
        'assetId' => 'assetId',
        'assetType' => 'assetType',
        'assetVersion' => 'assetVersion',
        'cleanRoomId' => 'cleanRoomId',
        'columns' => 'columns',
        'createdAt' => 'createdAt',
        'createdBy' => 'createdBy',
        'dataLevel' => 'dataLevel',
        'ownerAlias' => 'ownerAlias',
        'sourceCatalogId' => 'sourceCatalogId',
        'sourceDatabaseName' => 'sourceDatabaseName',
        'sourceTableName' => 'sourceTableName',
        'status' => 'status',
        'updatedAt' => 'updatedAt',
        'updatedBy' => 'updatedBy',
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

        if (null !== $this->assetId) {
            $res['assetId'] = $this->assetId;
        }

        if (null !== $this->assetType) {
            $res['assetType'] = $this->assetType;
        }

        if (null !== $this->assetVersion) {
            $res['assetVersion'] = $this->assetVersion;
        }

        if (null !== $this->cleanRoomId) {
            $res['cleanRoomId'] = $this->cleanRoomId;
        }

        if (null !== $this->columns) {
            if (\is_array($this->columns)) {
                $res['columns'] = [];
                $n1 = 0;
                foreach ($this->columns as $item1) {
                    $res['columns'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->createdAt) {
            $res['createdAt'] = $this->createdAt;
        }

        if (null !== $this->createdBy) {
            $res['createdBy'] = $this->createdBy;
        }

        if (null !== $this->dataLevel) {
            $res['dataLevel'] = $this->dataLevel;
        }

        if (null !== $this->ownerAlias) {
            $res['ownerAlias'] = $this->ownerAlias;
        }

        if (null !== $this->sourceCatalogId) {
            $res['sourceCatalogId'] = $this->sourceCatalogId;
        }

        if (null !== $this->sourceDatabaseName) {
            $res['sourceDatabaseName'] = $this->sourceDatabaseName;
        }

        if (null !== $this->sourceTableName) {
            $res['sourceTableName'] = $this->sourceTableName;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->updatedAt) {
            $res['updatedAt'] = $this->updatedAt;
        }

        if (null !== $this->updatedBy) {
            $res['updatedBy'] = $this->updatedBy;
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

        if (isset($map['assetId'])) {
            $model->assetId = $map['assetId'];
        }

        if (isset($map['assetType'])) {
            $model->assetType = $map['assetType'];
        }

        if (isset($map['assetVersion'])) {
            $model->assetVersion = $map['assetVersion'];
        }

        if (isset($map['cleanRoomId'])) {
            $model->cleanRoomId = $map['cleanRoomId'];
        }

        if (isset($map['columns'])) {
            if (!empty($map['columns'])) {
                $model->columns = [];
                $n1 = 0;
                foreach ($map['columns'] as $item1) {
                    $model->columns[$n1] = CleanRoomAssetColumn::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['createdAt'])) {
            $model->createdAt = $map['createdAt'];
        }

        if (isset($map['createdBy'])) {
            $model->createdBy = $map['createdBy'];
        }

        if (isset($map['dataLevel'])) {
            $model->dataLevel = $map['dataLevel'];
        }

        if (isset($map['ownerAlias'])) {
            $model->ownerAlias = $map['ownerAlias'];
        }

        if (isset($map['sourceCatalogId'])) {
            $model->sourceCatalogId = $map['sourceCatalogId'];
        }

        if (isset($map['sourceDatabaseName'])) {
            $model->sourceDatabaseName = $map['sourceDatabaseName'];
        }

        if (isset($map['sourceTableName'])) {
            $model->sourceTableName = $map['sourceTableName'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['updatedAt'])) {
            $model->updatedAt = $map['updatedAt'];
        }

        if (isset($map['updatedBy'])) {
            $model->updatedBy = $map['updatedBy'];
        }

        return $model;
    }
}
