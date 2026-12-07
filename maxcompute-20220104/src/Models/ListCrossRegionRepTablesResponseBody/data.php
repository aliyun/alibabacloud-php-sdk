<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListCrossRegionRepTablesResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListCrossRegionRepTablesResponseBody\data\crossRegionRepTables;

class data extends Model
{
    /**
     * @var crossRegionRepTables[]
     */
    public $crossRegionRepTables;

    /**
     * @var int
     */
    public $pageNumber;

    /**
     * @var int
     */
    public $pageSize;

    /**
     * @var int
     */
    public $totalCount;
    protected $_name = [
        'crossRegionRepTables' => 'crossRegionRepTables',
        'pageNumber' => 'pageNumber',
        'pageSize' => 'pageSize',
        'totalCount' => 'totalCount',
    ];

    public function validate()
    {
        if (\is_array($this->crossRegionRepTables)) {
            Model::validateArray($this->crossRegionRepTables);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->crossRegionRepTables) {
            if (\is_array($this->crossRegionRepTables)) {
                $res['crossRegionRepTables'] = [];
                $n1 = 0;
                foreach ($this->crossRegionRepTables as $item1) {
                    $res['crossRegionRepTables'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->pageNumber) {
            $res['pageNumber'] = $this->pageNumber;
        }

        if (null !== $this->pageSize) {
            $res['pageSize'] = $this->pageSize;
        }

        if (null !== $this->totalCount) {
            $res['totalCount'] = $this->totalCount;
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
        if (isset($map['crossRegionRepTables'])) {
            if (!empty($map['crossRegionRepTables'])) {
                $model->crossRegionRepTables = [];
                $n1 = 0;
                foreach ($map['crossRegionRepTables'] as $item1) {
                    $model->crossRegionRepTables[$n1] = crossRegionRepTables::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['pageNumber'])) {
            $model->pageNumber = $map['pageNumber'];
        }

        if (isset($map['pageSize'])) {
            $model->pageSize = $map['pageSize'];
        }

        if (isset($map['totalCount'])) {
            $model->totalCount = $map['totalCount'];
        }

        return $model;
    }
}
