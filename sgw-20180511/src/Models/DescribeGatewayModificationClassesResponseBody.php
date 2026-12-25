<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sgw\V20180511\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayModificationClassesResponseBody\targetGatewayClasses;

class DescribeGatewayModificationClassesResponseBody extends Model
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
     * @var bool
     */
    public $success;

    /**
     * @var targetGatewayClasses
     */
    public $targetGatewayClasses;
    protected $_name = [
        'code' => 'Code',
        'message' => 'Message',
        'requestId' => 'RequestId',
        'success' => 'Success',
        'targetGatewayClasses' => 'TargetGatewayClasses',
    ];

    public function validate()
    {
        if (null !== $this->targetGatewayClasses) {
            $this->targetGatewayClasses->validate();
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

        if (null !== $this->success) {
            $res['Success'] = $this->success;
        }

        if (null !== $this->targetGatewayClasses) {
            $res['TargetGatewayClasses'] = null !== $this->targetGatewayClasses ? $this->targetGatewayClasses->toArray($noStream) : $this->targetGatewayClasses;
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

        if (isset($map['Success'])) {
            $model->success = $map['Success'];
        }

        if (isset($map['TargetGatewayClasses'])) {
            $model->targetGatewayClasses = targetGatewayClasses::fromMap($map['TargetGatewayClasses']);
        }

        return $model;
    }
}
