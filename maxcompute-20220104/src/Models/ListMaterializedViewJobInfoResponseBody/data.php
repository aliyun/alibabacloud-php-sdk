<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMaterializedViewJobInfoResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMaterializedViewJobInfoResponseBody\data\materializedViewJobInfoList;

class data extends Model
{
    /**
     * @var materializedViewJobInfoList[]
     */
    public $materializedViewJobInfoList;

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
        'materializedViewJobInfoList' => 'materializedViewJobInfoList',
        'pageNumber' => 'pageNumber',
        'pageSize' => 'pageSize',
        'totalCount' => 'totalCount',
    ];

    public function validate()
    {
        if (\is_array($this->materializedViewJobInfoList)) {
            Model::validateArray($this->materializedViewJobInfoList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->materializedViewJobInfoList) {
            if (\is_array($this->materializedViewJobInfoList)) {
                $res['materializedViewJobInfoList'] = [];
                $n1 = 0;
                foreach ($this->materializedViewJobInfoList as $item1) {
                    $res['materializedViewJobInfoList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['materializedViewJobInfoList'])) {
            if (!empty($map['materializedViewJobInfoList'])) {
                $model->materializedViewJobInfoList = [];
                $n1 = 0;
                foreach ($map['materializedViewJobInfoList'] as $item1) {
                    $model->materializedViewJobInfoList[$n1] = materializedViewJobInfoList::fromMap($item1);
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
