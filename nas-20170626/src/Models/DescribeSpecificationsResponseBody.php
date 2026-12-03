<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\NAS\V20170626\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\NAS\V20170626\Models\DescribeSpecificationsResponseBody\specifications;

class DescribeSpecificationsResponseBody extends Model
{
    /**
     * @var string
     */
    public $requestId;

    /**
     * @var specifications
     */
    public $specifications;
    protected $_name = [
        'requestId' => 'RequestId',
        'specifications' => 'Specifications',
    ];

    public function validate()
    {
        if (null !== $this->specifications) {
            $this->specifications->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->specifications) {
            $res['Specifications'] = null !== $this->specifications ? $this->specifications->toArray($noStream) : $this->specifications;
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

        if (isset($map['Specifications'])) {
            $model->specifications = specifications::fromMap($map['Specifications']);
        }

        return $model;
    }
}
