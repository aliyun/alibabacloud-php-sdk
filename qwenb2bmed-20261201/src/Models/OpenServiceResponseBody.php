<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\QwenB2BMed\V20261201\Models;

use AlibabaCloud\Dara\Model;

class OpenServiceResponseBody extends Model
{
    /**
     * @var string
     */
    public $accessKey;

    /**
     * @var string
     */
    public $orderId;

    /**
     * @var string
     */
    public $secretKey;

    /**
     * @var string
     */
    public $spInstanceId;

    /**
     * @var string
     */
    public $status;
    protected $_name = [
        'accessKey' => 'accessKey',
        'orderId' => 'orderId',
        'secretKey' => 'secretKey',
        'spInstanceId' => 'spInstanceId',
        'status' => 'status',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->accessKey) {
            $res['accessKey'] = $this->accessKey;
        }

        if (null !== $this->orderId) {
            $res['orderId'] = $this->orderId;
        }

        if (null !== $this->secretKey) {
            $res['secretKey'] = $this->secretKey;
        }

        if (null !== $this->spInstanceId) {
            $res['spInstanceId'] = $this->spInstanceId;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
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
        if (isset($map['accessKey'])) {
            $model->accessKey = $map['accessKey'];
        }

        if (isset($map['orderId'])) {
            $model->orderId = $map['orderId'];
        }

        if (isset($map['secretKey'])) {
            $model->secretKey = $map['secretKey'];
        }

        if (isset($map['spInstanceId'])) {
            $model->spInstanceId = $map['spInstanceId'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        return $model;
    }
}
