<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Quickbipublic\V20220101\Models\SetUserCreditLimitResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Quickbipublic\V20220101\Models\SetUserCreditLimitResponseBody\result\failedList;

class result extends Model
{
    /**
     * @var failedList[]
     */
    public $failedList;

    /**
     * @var int
     */
    public $successCount;
    protected $_name = [
        'failedList' => 'FailedList',
        'successCount' => 'SuccessCount',
    ];

    public function validate()
    {
        if (\is_array($this->failedList)) {
            Model::validateArray($this->failedList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->failedList) {
            if (\is_array($this->failedList)) {
                $res['FailedList'] = [];
                $n1 = 0;
                foreach ($this->failedList as $item1) {
                    $res['FailedList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->successCount) {
            $res['SuccessCount'] = $this->successCount;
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
        if (isset($map['FailedList'])) {
            if (!empty($map['FailedList'])) {
                $model->failedList = [];
                $n1 = 0;
                foreach ($map['FailedList'] as $item1) {
                    $model->failedList[$n1] = failedList::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['SuccessCount'])) {
            $model->successCount = $map['SuccessCount'];
        }

        return $model;
    }
}
