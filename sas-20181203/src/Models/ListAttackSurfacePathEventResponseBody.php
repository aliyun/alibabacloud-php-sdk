<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sas\V20181203\Models\ListAttackSurfacePathEventResponseBody\attackSurfacePathEventList;
use AlibabaCloud\SDK\Sas\V20181203\Models\ListAttackSurfacePathEventResponseBody\pageInfo;

class ListAttackSurfacePathEventResponseBody extends Model
{
    /**
     * @var attackSurfacePathEventList[]
     */
    public $attackSurfacePathEventList;

    /**
     * @var pageInfo
     */
    public $pageInfo;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'attackSurfacePathEventList' => 'AttackSurfacePathEventList',
        'pageInfo' => 'PageInfo',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        if (\is_array($this->attackSurfacePathEventList)) {
            Model::validateArray($this->attackSurfacePathEventList);
        }
        if (null !== $this->pageInfo) {
            $this->pageInfo->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->attackSurfacePathEventList) {
            if (\is_array($this->attackSurfacePathEventList)) {
                $res['AttackSurfacePathEventList'] = [];
                $n1 = 0;
                foreach ($this->attackSurfacePathEventList as $item1) {
                    $res['AttackSurfacePathEventList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->pageInfo) {
            $res['PageInfo'] = null !== $this->pageInfo ? $this->pageInfo->toArray($noStream) : $this->pageInfo;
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
        if (isset($map['AttackSurfacePathEventList'])) {
            if (!empty($map['AttackSurfacePathEventList'])) {
                $model->attackSurfacePathEventList = [];
                $n1 = 0;
                foreach ($map['AttackSurfacePathEventList'] as $item1) {
                    $model->attackSurfacePathEventList[$n1] = attackSurfacePathEventList::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['PageInfo'])) {
            $model->pageInfo = pageInfo::fromMap($map['PageInfo']);
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        return $model;
    }
}
