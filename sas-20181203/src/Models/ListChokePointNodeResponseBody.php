<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sas\V20181203\Models\ListChokePointNodeResponseBody\chokePointNodeList;
use AlibabaCloud\SDK\Sas\V20181203\Models\ListChokePointNodeResponseBody\pageInfo;

class ListChokePointNodeResponseBody extends Model
{
    /**
     * @var chokePointNodeList[]
     */
    public $chokePointNodeList;

    /**
     * @var pageInfo
     */
    public $pageInfo;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'chokePointNodeList' => 'ChokePointNodeList',
        'pageInfo' => 'PageInfo',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        if (\is_array($this->chokePointNodeList)) {
            Model::validateArray($this->chokePointNodeList);
        }
        if (null !== $this->pageInfo) {
            $this->pageInfo->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->chokePointNodeList) {
            if (\is_array($this->chokePointNodeList)) {
                $res['ChokePointNodeList'] = [];
                $n1 = 0;
                foreach ($this->chokePointNodeList as $item1) {
                    $res['ChokePointNodeList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['ChokePointNodeList'])) {
            if (!empty($map['ChokePointNodeList'])) {
                $model->chokePointNodeList = [];
                $n1 = 0;
                foreach ($map['ChokePointNodeList'] as $item1) {
                    $model->chokePointNodeList[$n1] = chokePointNodeList::fromMap($item1);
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
