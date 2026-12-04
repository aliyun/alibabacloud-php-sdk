<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ecd\V20200930\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Ecd\V20200930\Models\DescribeOfficeSiteIpv6InfoResponseBody\ipv6Info;

class DescribeOfficeSiteIpv6InfoResponseBody extends Model
{
    /**
     * @var ipv6Info
     */
    public $ipv6Info;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'ipv6Info' => 'Ipv6Info',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        if (null !== $this->ipv6Info) {
            $this->ipv6Info->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->ipv6Info) {
            $res['Ipv6Info'] = null !== $this->ipv6Info ? $this->ipv6Info->toArray($noStream) : $this->ipv6Info;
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
        if (isset($map['Ipv6Info'])) {
            $model->ipv6Info = ipv6Info::fromMap($map['Ipv6Info']);
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        return $model;
    }
}
