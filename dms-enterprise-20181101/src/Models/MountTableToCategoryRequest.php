<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dmsenterprise\V20181101\Models;

use AlibabaCloud\Dara\Model;

class MountTableToCategoryRequest extends Model
{
    /**
     * @var int
     */
    public $categoryId;

    /**
     * @var string
     */
    public $categoryPath;

    /**
     * @var bool
     */
    public $createMissingCategory;

    /**
     * @var string
     */
    public $dbId;

    /**
     * @var int
     */
    public $parentCategoryId;

    /**
     * @var string
     */
    public $tableName;

    /**
     * @var int
     */
    public $tid;
    protected $_name = [
        'categoryId' => 'CategoryId',
        'categoryPath' => 'CategoryPath',
        'createMissingCategory' => 'CreateMissingCategory',
        'dbId' => 'DbId',
        'parentCategoryId' => 'ParentCategoryId',
        'tableName' => 'TableName',
        'tid' => 'Tid',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->categoryId) {
            $res['CategoryId'] = $this->categoryId;
        }

        if (null !== $this->categoryPath) {
            $res['CategoryPath'] = $this->categoryPath;
        }

        if (null !== $this->createMissingCategory) {
            $res['CreateMissingCategory'] = $this->createMissingCategory;
        }

        if (null !== $this->dbId) {
            $res['DbId'] = $this->dbId;
        }

        if (null !== $this->parentCategoryId) {
            $res['ParentCategoryId'] = $this->parentCategoryId;
        }

        if (null !== $this->tableName) {
            $res['TableName'] = $this->tableName;
        }

        if (null !== $this->tid) {
            $res['Tid'] = $this->tid;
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
        if (isset($map['CategoryId'])) {
            $model->categoryId = $map['CategoryId'];
        }

        if (isset($map['CategoryPath'])) {
            $model->categoryPath = $map['CategoryPath'];
        }

        if (isset($map['CreateMissingCategory'])) {
            $model->createMissingCategory = $map['CreateMissingCategory'];
        }

        if (isset($map['DbId'])) {
            $model->dbId = $map['DbId'];
        }

        if (isset($map['ParentCategoryId'])) {
            $model->parentCategoryId = $map['ParentCategoryId'];
        }

        if (isset($map['TableName'])) {
            $model->tableName = $map['TableName'];
        }

        if (isset($map['Tid'])) {
            $model->tid = $map['Tid'];
        }

        return $model;
    }
}
