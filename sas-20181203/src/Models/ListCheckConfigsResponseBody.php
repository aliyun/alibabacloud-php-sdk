<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sas\V20181203\Models\ListCheckConfigsResponseBody\checkConfigs;

class ListCheckConfigsResponseBody extends Model
{
    /**
     * @var checkConfigs[]
     */
    public $checkConfigs;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var int
     */
    public $totalCount;
    protected $_name = [
        'checkConfigs' => 'CheckConfigs',
        'requestId' => 'RequestId',
        'totalCount' => 'TotalCount',
    ];

    public function validate()
    {
        if (\is_array($this->checkConfigs)) {
            Model::validateArray($this->checkConfigs);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->checkConfigs) {
            if (\is_array($this->checkConfigs)) {
                $res['CheckConfigs'] = [];
                $n1 = 0;
                foreach ($this->checkConfigs as $item1) {
                    $res['CheckConfigs'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['CheckConfigs'])) {
            if (!empty($map['CheckConfigs'])) {
                $model->checkConfigs = [];
                $n1 = 0;
                foreach ($map['CheckConfigs'] as $item1) {
                    $model->checkConfigs[$n1] = checkConfigs::fromMap($item1);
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
