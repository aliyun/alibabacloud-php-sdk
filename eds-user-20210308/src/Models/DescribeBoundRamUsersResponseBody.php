<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Edsuser\V20210308\Models;

use AlibabaCloud\Dara\Model;

class DescribeBoundRamUsersResponseBody extends Model
{
    /**
     * @var string[]
     */
    public $ramIds;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'ramIds' => 'RamIds',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        if (\is_array($this->ramIds)) {
            Model::validateArray($this->ramIds);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->ramIds) {
            if (\is_array($this->ramIds)) {
                $res['RamIds'] = [];
                $n1 = 0;
                foreach ($this->ramIds as $item1) {
                    $res['RamIds'][$n1] = $item1;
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
        if (isset($map['RamIds'])) {
            if (!empty($map['RamIds'])) {
                $model->ramIds = [];
                $n1 = 0;
                foreach ($map['RamIds'] as $item1) {
                    $model->ramIds[$n1] = $item1;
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
