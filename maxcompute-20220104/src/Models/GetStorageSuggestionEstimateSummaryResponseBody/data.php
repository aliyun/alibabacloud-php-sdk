<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetStorageSuggestionEstimateSummaryResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetStorageSuggestionEstimateSummaryResponseBody\data\storageCostInfoList;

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
     * @var storageCostInfoList[]
     */
    public $storageCostInfoList;
    protected $_name = [
        'comment' => 'comment',
        'date' => 'date',
        'storageCostInfoList' => 'storageCostInfoList',
    ];

    public function validate()
    {
        if (\is_array($this->storageCostInfoList)) {
            Model::validateArray($this->storageCostInfoList);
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

        if (null !== $this->storageCostInfoList) {
            if (\is_array($this->storageCostInfoList)) {
                $res['storageCostInfoList'] = [];
                $n1 = 0;
                foreach ($this->storageCostInfoList as $item1) {
                    $res['storageCostInfoList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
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

        if (isset($map['storageCostInfoList'])) {
            if (!empty($map['storageCostInfoList'])) {
                $model->storageCostInfoList = [];
                $n1 = 0;
                foreach ($map['storageCostInfoList'] as $item1) {
                    $model->storageCostInfoList[$n1] = storageCostInfoList::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
