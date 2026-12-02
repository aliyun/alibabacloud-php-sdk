<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\SasRasp\V20240727\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\SasRasp\V20240727\Models\DescribeSaeMsgByPodListResponseBody\podAccessRaspList;

class DescribeSaeMsgByPodListResponseBody extends Model
{
    /**
     * @var podAccessRaspList[]
     */
    public $podAccessRaspList;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'podAccessRaspList' => 'PodAccessRaspList',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        if (\is_array($this->podAccessRaspList)) {
            Model::validateArray($this->podAccessRaspList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->podAccessRaspList) {
            if (\is_array($this->podAccessRaspList)) {
                $res['PodAccessRaspList'] = [];
                $n1 = 0;
                foreach ($this->podAccessRaspList as $item1) {
                    $res['PodAccessRaspList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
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
        if (isset($map['PodAccessRaspList'])) {
            if (!empty($map['PodAccessRaspList'])) {
                $model->podAccessRaspList = [];
                $n1 = 0;
                foreach ($map['PodAccessRaspList'] as $item1) {
                    $model->podAccessRaspList[$n1] = podAccessRaspList::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        return $model;
    }
}
