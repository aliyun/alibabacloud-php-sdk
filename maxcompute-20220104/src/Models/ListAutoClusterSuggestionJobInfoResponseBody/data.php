<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListAutoClusterSuggestionJobInfoResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListAutoClusterSuggestionJobInfoResponseBody\data\autoClusterJobList;

class data extends Model
{
    /**
     * @var autoClusterJobList[]
     */
    public $autoClusterJobList;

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
        'autoClusterJobList' => 'autoClusterJobList',
        'pageNumber' => 'pageNumber',
        'pageSize' => 'pageSize',
        'totalCount' => 'totalCount',
    ];

    public function validate()
    {
        if (\is_array($this->autoClusterJobList)) {
            Model::validateArray($this->autoClusterJobList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->autoClusterJobList) {
            if (\is_array($this->autoClusterJobList)) {
                $res['autoClusterJobList'] = [];
                $n1 = 0;
                foreach ($this->autoClusterJobList as $item1) {
                    $res['autoClusterJobList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['autoClusterJobList'])) {
            if (!empty($map['autoClusterJobList'])) {
                $model->autoClusterJobList = [];
                $n1 = 0;
                foreach ($map['autoClusterJobList'] as $item1) {
                    $model->autoClusterJobList[$n1] = autoClusterJobList::fromMap($item1);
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
