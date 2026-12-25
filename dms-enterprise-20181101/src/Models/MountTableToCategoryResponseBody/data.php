<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dmsenterprise\V20181101\Models\MountTableToCategoryResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var int
     */
    public $categoryId;

    /**
     * @var bool
     */
    public $newlyMounted;

    /**
     * @var int[]
     */
    public $removedCategoryIds;

    /**
     * @var int
     */
    public $tableId;
    protected $_name = [
        'categoryId' => 'CategoryId',
        'newlyMounted' => 'NewlyMounted',
        'removedCategoryIds' => 'RemovedCategoryIds',
        'tableId' => 'TableId',
    ];

    public function validate()
    {
        if (\is_array($this->removedCategoryIds)) {
            Model::validateArray($this->removedCategoryIds);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->categoryId) {
            $res['CategoryId'] = $this->categoryId;
        }

        if (null !== $this->newlyMounted) {
            $res['NewlyMounted'] = $this->newlyMounted;
        }

        if (null !== $this->removedCategoryIds) {
            if (\is_array($this->removedCategoryIds)) {
                $res['RemovedCategoryIds'] = [];
                $n1 = 0;
                foreach ($this->removedCategoryIds as $item1) {
                    $res['RemovedCategoryIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->tableId) {
            $res['TableId'] = $this->tableId;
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

        if (isset($map['NewlyMounted'])) {
            $model->newlyMounted = $map['NewlyMounted'];
        }

        if (isset($map['RemovedCategoryIds'])) {
            if (!empty($map['RemovedCategoryIds'])) {
                $model->removedCategoryIds = [];
                $n1 = 0;
                foreach ($map['RemovedCategoryIds'] as $item1) {
                    $model->removedCategoryIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['TableId'])) {
            $model->tableId = $map['TableId'];
        }

        return $model;
    }
}
