<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Edsuser\V20210308\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Edsuser\V20210308\Models\DescribeUsersBasicInfoByWyIdResponseBody\usersBasicInfo;

class DescribeUsersBasicInfoByWyIdResponseBody extends Model
{
    /**
     * @var string
     */
    public $requestId;

    /**
     * @var usersBasicInfo[]
     */
    public $usersBasicInfo;
    protected $_name = [
        'requestId' => 'RequestId',
        'usersBasicInfo' => 'UsersBasicInfo',
    ];

    public function validate()
    {
        if (\is_array($this->usersBasicInfo)) {
            Model::validateArray($this->usersBasicInfo);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->usersBasicInfo) {
            if (\is_array($this->usersBasicInfo)) {
                $res['UsersBasicInfo'] = [];
                $n1 = 0;
                foreach ($this->usersBasicInfo as $item1) {
                    $res['UsersBasicInfo'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['UsersBasicInfo'])) {
            if (!empty($map['UsersBasicInfo'])) {
                $model->usersBasicInfo = [];
                $n1 = 0;
                foreach ($map['UsersBasicInfo'] as $item1) {
                    $model->usersBasicInfo[$n1] = usersBasicInfo::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
