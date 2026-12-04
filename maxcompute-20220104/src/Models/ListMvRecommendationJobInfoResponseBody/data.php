<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMvRecommendationJobInfoResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMvRecommendationJobInfoResponseBody\data\mvRecommendationJobInfoList;

class data extends Model
{
    /**
     * @var mvRecommendationJobInfoList[]
     */
    public $mvRecommendationJobInfoList;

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
        'mvRecommendationJobInfoList' => 'mvRecommendationJobInfoList',
        'pageNumber' => 'pageNumber',
        'pageSize' => 'pageSize',
        'totalCount' => 'totalCount',
    ];

    public function validate()
    {
        if (\is_array($this->mvRecommendationJobInfoList)) {
            Model::validateArray($this->mvRecommendationJobInfoList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->mvRecommendationJobInfoList) {
            if (\is_array($this->mvRecommendationJobInfoList)) {
                $res['mvRecommendationJobInfoList'] = [];
                $n1 = 0;
                foreach ($this->mvRecommendationJobInfoList as $item1) {
                    $res['mvRecommendationJobInfoList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['mvRecommendationJobInfoList'])) {
            if (!empty($map['mvRecommendationJobInfoList'])) {
                $model->mvRecommendationJobInfoList = [];
                $n1 = 0;
                foreach ($map['mvRecommendationJobInfoList'] as $item1) {
                    $model->mvRecommendationJobInfoList[$n1] = mvRecommendationJobInfoList::fromMap($item1);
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
