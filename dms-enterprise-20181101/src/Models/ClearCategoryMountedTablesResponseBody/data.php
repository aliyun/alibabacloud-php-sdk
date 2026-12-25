<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dmsenterprise\V20181101\Models\ClearCategoryMountedTablesResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var int
     */
    public $categoryId;

    /**
     * @var string
     */
    public $categoryName;

    /**
     * @var int
     */
    public $clearedRelationCount;

    /**
     * @var int
     */
    public $clearedTableCount;

    /**
     * @var int[]
     */
    public $clearedTableIds;

    /**
     * @var bool
     */
    public $dryRun;

    /**
     * @var int
     */
    public $scannedCategoryCount;
    protected $_name = [
        'categoryId' => 'CategoryId',
        'categoryName' => 'CategoryName',
        'clearedRelationCount' => 'ClearedRelationCount',
        'clearedTableCount' => 'ClearedTableCount',
        'clearedTableIds' => 'ClearedTableIds',
        'dryRun' => 'DryRun',
        'scannedCategoryCount' => 'ScannedCategoryCount',
    ];

    public function validate()
    {
        if (\is_array($this->clearedTableIds)) {
            Model::validateArray($this->clearedTableIds);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->categoryId) {
            $res['CategoryId'] = $this->categoryId;
        }

        if (null !== $this->categoryName) {
            $res['CategoryName'] = $this->categoryName;
        }

        if (null !== $this->clearedRelationCount) {
            $res['ClearedRelationCount'] = $this->clearedRelationCount;
        }

        if (null !== $this->clearedTableCount) {
            $res['ClearedTableCount'] = $this->clearedTableCount;
        }

        if (null !== $this->clearedTableIds) {
            if (\is_array($this->clearedTableIds)) {
                $res['ClearedTableIds'] = [];
                $n1 = 0;
                foreach ($this->clearedTableIds as $item1) {
                    $res['ClearedTableIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->dryRun) {
            $res['DryRun'] = $this->dryRun;
        }

        if (null !== $this->scannedCategoryCount) {
            $res['ScannedCategoryCount'] = $this->scannedCategoryCount;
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

        if (isset($map['CategoryName'])) {
            $model->categoryName = $map['CategoryName'];
        }

        if (isset($map['ClearedRelationCount'])) {
            $model->clearedRelationCount = $map['ClearedRelationCount'];
        }

        if (isset($map['ClearedTableCount'])) {
            $model->clearedTableCount = $map['ClearedTableCount'];
        }

        if (isset($map['ClearedTableIds'])) {
            if (!empty($map['ClearedTableIds'])) {
                $model->clearedTableIds = [];
                $n1 = 0;
                foreach ($map['ClearedTableIds'] as $item1) {
                    $model->clearedTableIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['DryRun'])) {
            $model->dryRun = $map['DryRun'];
        }

        if (isset($map['ScannedCategoryCount'])) {
            $model->scannedCategoryCount = $map['ScannedCategoryCount'];
        }

        return $model;
    }
}
