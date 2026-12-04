<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMvRecommendationsByProjectResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMvRecommendationsByProjectResponseBody\data\mvRecommendationList;

class data extends Model
{
    /**
     * @var mvRecommendationList[]
     */
    public $mvRecommendationList;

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
        'mvRecommendationList' => 'mvRecommendationList',
        'pageNumber' => 'pageNumber',
        'pageSize' => 'pageSize',
        'totalCount' => 'totalCount',
    ];

    public function validate()
    {
        if (\is_array($this->mvRecommendationList)) {
            Model::validateArray($this->mvRecommendationList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->mvRecommendationList) {
            if (\is_array($this->mvRecommendationList)) {
                $res['mvRecommendationList'] = [];
                $n1 = 0;
                foreach ($this->mvRecommendationList as $item1) {
                    $res['mvRecommendationList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['mvRecommendationList'])) {
            if (!empty($map['mvRecommendationList'])) {
                $model->mvRecommendationList = [];
                $n1 = 0;
                foreach ($map['mvRecommendationList'] as $item1) {
                    $model->mvRecommendationList[$n1] = mvRecommendationList::fromMap($item1);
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
