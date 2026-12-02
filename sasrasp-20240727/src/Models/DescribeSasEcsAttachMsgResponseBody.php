<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\SasRasp\V20240727\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\SasRasp\V20240727\Models\DescribeSasEcsAttachMsgResponseBody\ecsAttachMsgList;

class DescribeSasEcsAttachMsgResponseBody extends Model
{
    /**
     * @var ecsAttachMsgList[]
     */
    public $ecsAttachMsgList;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var int
     */
    public $totalCount;
    protected $_name = [
        'ecsAttachMsgList' => 'EcsAttachMsgList',
        'requestId' => 'RequestId',
        'totalCount' => 'TotalCount',
    ];

    public function validate()
    {
        if (\is_array($this->ecsAttachMsgList)) {
            Model::validateArray($this->ecsAttachMsgList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->ecsAttachMsgList) {
            if (\is_array($this->ecsAttachMsgList)) {
                $res['EcsAttachMsgList'] = [];
                $n1 = 0;
                foreach ($this->ecsAttachMsgList as $item1) {
                    $res['EcsAttachMsgList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->totalCount) {
            $res['TotalCount'] = $this->totalCount;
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
        if (isset($map['EcsAttachMsgList'])) {
            if (!empty($map['EcsAttachMsgList'])) {
                $model->ecsAttachMsgList = [];
                $n1 = 0;
                foreach ($map['EcsAttachMsgList'] as $item1) {
                    $model->ecsAttachMsgList[$n1] = ecsAttachMsgList::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['TotalCount'])) {
            $model->totalCount = $map['TotalCount'];
        }

        return $model;
    }
}
