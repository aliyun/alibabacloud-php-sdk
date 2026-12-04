<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListAutoMvByProjectResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListAutoMvByProjectResponseBody\data\autoMvInfoList;

class data extends Model
{
    /**
     * @var autoMvInfoList[]
     */
    public $autoMvInfoList;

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
        'autoMvInfoList' => 'autoMvInfoList',
        'pageNumber' => 'pageNumber',
        'pageSize' => 'pageSize',
        'totalCount' => 'totalCount',
    ];

    public function validate()
    {
        if (\is_array($this->autoMvInfoList)) {
            Model::validateArray($this->autoMvInfoList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->autoMvInfoList) {
            if (\is_array($this->autoMvInfoList)) {
                $res['autoMvInfoList'] = [];
                $n1 = 0;
                foreach ($this->autoMvInfoList as $item1) {
                    $res['autoMvInfoList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['autoMvInfoList'])) {
            if (!empty($map['autoMvInfoList'])) {
                $model->autoMvInfoList = [];
                $n1 = 0;
                foreach ($map['autoMvInfoList'] as $item1) {
                    $model->autoMvInfoList[$n1] = autoMvInfoList::fromMap($item1);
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
