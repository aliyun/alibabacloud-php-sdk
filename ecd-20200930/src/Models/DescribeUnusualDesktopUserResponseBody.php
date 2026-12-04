<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ecd\V20200930\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeUnusualDesktopUserResponseBody\unusualDesktopUsers;

class DescribeUnusualDesktopUserResponseBody extends Model
{
    /**
     * @var string
     */
    public $nextToken;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var int
     */
    public $totalCount;

    /**
     * @var unusualDesktopUsers[]
     */
    public $unusualDesktopUsers;
    protected $_name = [
        'nextToken' => 'NextToken',
        'requestId' => 'RequestId',
        'totalCount' => 'TotalCount',
        'unusualDesktopUsers' => 'UnusualDesktopUsers',
    ];

    public function validate()
    {
        if (\is_array($this->unusualDesktopUsers)) {
            Model::validateArray($this->unusualDesktopUsers);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->nextToken) {
            $res['NextToken'] = $this->nextToken;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->totalCount) {
            $res['TotalCount'] = $this->totalCount;
        }

        if (null !== $this->unusualDesktopUsers) {
            if (\is_array($this->unusualDesktopUsers)) {
                $res['UnusualDesktopUsers'] = [];
                $n1 = 0;
                foreach ($this->unusualDesktopUsers as $item1) {
                    $res['UnusualDesktopUsers'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['NextToken'])) {
            $model->nextToken = $map['NextToken'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['TotalCount'])) {
            $model->totalCount = $map['TotalCount'];
        }

        if (isset($map['UnusualDesktopUsers'])) {
            if (!empty($map['UnusualDesktopUsers'])) {
                $model->unusualDesktopUsers = [];
                $n1 = 0;
                foreach ($map['UnusualDesktopUsers'] as $item1) {
                    $model->unusualDesktopUsers[$n1] = unusualDesktopUsers::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
