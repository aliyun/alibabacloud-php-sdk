<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetStorageSuggestionEstimateInfoResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetStorageSuggestionEstimateInfoResponseBody\data\storageSuggestionInfoList;

class data extends Model
{
    /**
     * @var string
     */
    public $comment;

    /**
     * @var string
     */
    public $date;

    /**
     * @var int
     */
    public $pageNumber;

    /**
     * @var int
     */
    public $pageSize;

    /**
     * @var storageSuggestionInfoList[]
     */
    public $storageSuggestionInfoList;

    /**
     * @var int
     */
    public $totalCount;
    protected $_name = [
        'comment' => 'comment',
        'date' => 'date',
        'pageNumber' => 'pageNumber',
        'pageSize' => 'pageSize',
        'storageSuggestionInfoList' => 'storageSuggestionInfoList',
        'totalCount' => 'totalCount',
    ];

    public function validate()
    {
        if (\is_array($this->storageSuggestionInfoList)) {
            Model::validateArray($this->storageSuggestionInfoList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->comment) {
            $res['comment'] = $this->comment;
        }

        if (null !== $this->date) {
            $res['date'] = $this->date;
        }

        if (null !== $this->pageNumber) {
            $res['pageNumber'] = $this->pageNumber;
        }

        if (null !== $this->pageSize) {
            $res['pageSize'] = $this->pageSize;
        }

        if (null !== $this->storageSuggestionInfoList) {
            if (\is_array($this->storageSuggestionInfoList)) {
                $res['storageSuggestionInfoList'] = [];
                $n1 = 0;
                foreach ($this->storageSuggestionInfoList as $item1) {
                    $res['storageSuggestionInfoList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['comment'])) {
            $model->comment = $map['comment'];
        }

        if (isset($map['date'])) {
            $model->date = $map['date'];
        }

        if (isset($map['pageNumber'])) {
            $model->pageNumber = $map['pageNumber'];
        }

        if (isset($map['pageSize'])) {
            $model->pageSize = $map['pageSize'];
        }

        if (isset($map['storageSuggestionInfoList'])) {
            if (!empty($map['storageSuggestionInfoList'])) {
                $model->storageSuggestionInfoList = [];
                $n1 = 0;
                foreach ($map['storageSuggestionInfoList'] as $item1) {
                    $model->storageSuggestionInfoList[$n1] = storageSuggestionInfoList::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['totalCount'])) {
            $model->totalCount = $map['totalCount'];
        }

        return $model;
    }
}
