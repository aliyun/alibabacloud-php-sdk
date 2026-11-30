<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Wafopenapi\V20170930\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Wafopenapi\V20170930\Models\DescribeDomainNamesResponseBody\domainNames;

class DescribeDomainNamesResponseBody extends Model
{
    /**
     * @var domainNames
     */
    public $domainNames;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'domainNames' => 'DomainNames',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        if (null !== $this->domainNames) {
            $this->domainNames->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->domainNames) {
            $res['DomainNames'] = null !== $this->domainNames ? $this->domainNames->toArray($noStream) : $this->domainNames;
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
        if (isset($map['DomainNames'])) {
            $model->domainNames = domainNames::fromMap($map['DomainNames']);
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        return $model;
    }
}
