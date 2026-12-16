<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sas\V20181203\Models\DescribeBinarySecurityPolicyResponseBody\binarySecurityPolicy;

class DescribeBinarySecurityPolicyResponseBody extends Model
{
    /**
     * @var binarySecurityPolicy
     */
    public $binarySecurityPolicy;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'binarySecurityPolicy' => 'BinarySecurityPolicy',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        if (null !== $this->binarySecurityPolicy) {
            $this->binarySecurityPolicy->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->binarySecurityPolicy) {
            $res['BinarySecurityPolicy'] = null !== $this->binarySecurityPolicy ? $this->binarySecurityPolicy->toArray($noStream) : $this->binarySecurityPolicy;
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
        if (isset($map['BinarySecurityPolicy'])) {
            $model->binarySecurityPolicy = binarySecurityPolicy::fromMap($map['BinarySecurityPolicy']);
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        return $model;
    }
}
