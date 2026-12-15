<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cloudfw\V20171207\Models;

use AlibabaCloud\Dara\Model;

class CreateTlsInspectRuleResponseBody extends Model
{
    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string
     */
    public $tlsInspectRuleId;
    protected $_name = [
        'requestId' => 'RequestId',
        'tlsInspectRuleId' => 'TlsInspectRuleId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->tlsInspectRuleId) {
            $res['TlsInspectRuleId'] = $this->tlsInspectRuleId;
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

        if (isset($map['TlsInspectRuleId'])) {
            $model->tlsInspectRuleId = $map['TlsInspectRuleId'];
        }

        return $model;
    }
}
