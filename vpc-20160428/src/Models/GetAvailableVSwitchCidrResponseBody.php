<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Vpc\V20160428\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Vpc\V20160428\Models\GetAvailableVSwitchCidrResponseBody\availableCidrs;

class GetAvailableVSwitchCidrResponseBody extends Model
{
    /**
     * @var availableCidrs[]
     */
    public $availableCidrs;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string
     */
    public $totalCount;
    protected $_name = [
        'availableCidrs' => 'AvailableCidrs',
        'requestId' => 'RequestId',
        'totalCount' => 'TotalCount',
    ];

    public function validate()
    {
        if (\is_array($this->availableCidrs)) {
            Model::validateArray($this->availableCidrs);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->availableCidrs) {
            if (\is_array($this->availableCidrs)) {
                $res['AvailableCidrs'] = [];
                $n1 = 0;
                foreach ($this->availableCidrs as $item1) {
                    $res['AvailableCidrs'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['AvailableCidrs'])) {
            if (!empty($map['AvailableCidrs'])) {
                $model->availableCidrs = [];
                $n1 = 0;
                foreach ($map['AvailableCidrs'] as $item1) {
                    $model->availableCidrs[$n1] = availableCidrs::fromMap($item1);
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
