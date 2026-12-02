<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeSitePairSecurityGroupMappingsResponseBody\securityGroupMappings;

class DescribeSitePairSecurityGroupMappingsResponseBody extends Model
{
    /**
     * @var string
     */
    public $code;

    /**
     * @var string
     */
    public $message;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var securityGroupMappings
     */
    public $securityGroupMappings;

    /**
     * @var bool
     */
    public $success;
    protected $_name = [
        'code' => 'Code',
        'message' => 'Message',
        'requestId' => 'RequestId',
        'securityGroupMappings' => 'SecurityGroupMappings',
        'success' => 'Success',
    ];

    public function validate()
    {
        if (null !== $this->securityGroupMappings) {
            $this->securityGroupMappings->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->code) {
            $res['Code'] = $this->code;
        }

        if (null !== $this->message) {
            $res['Message'] = $this->message;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->securityGroupMappings) {
            $res['SecurityGroupMappings'] = null !== $this->securityGroupMappings ? $this->securityGroupMappings->toArray($noStream) : $this->securityGroupMappings;
        }

        if (null !== $this->success) {
            $res['Success'] = $this->success;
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
        if (isset($map['Code'])) {
            $model->code = $map['Code'];
        }

        if (isset($map['Message'])) {
            $model->message = $map['Message'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['SecurityGroupMappings'])) {
            $model->securityGroupMappings = securityGroupMappings::fromMap($map['SecurityGroupMappings']);
        }

        if (isset($map['Success'])) {
            $model->success = $map['Success'];
        }

        return $model;
    }
}
