<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dmsdg\V20230914\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\GetUserGatewayInstancesResponseBody\accessDeniedDetail;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\GetUserGatewayInstancesResponseBody\gatewayInstanceList;

class GetUserGatewayInstancesResponseBody extends Model
{
    /**
     * @var accessDeniedDetail
     */
    public $accessDeniedDetail;

    /**
     * @var string
     */
    public $code;

    /**
     * @var string
     */
    public $errorMsg;

    /**
     * @var gatewayInstanceList[]
     */
    public $gatewayInstanceList;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var bool
     */
    public $success;
    protected $_name = [
        'accessDeniedDetail' => 'AccessDeniedDetail',
        'code' => 'Code',
        'errorMsg' => 'ErrorMsg',
        'gatewayInstanceList' => 'GatewayInstanceList',
        'requestId' => 'RequestId',
        'success' => 'Success',
    ];

    public function validate()
    {
        if (null !== $this->accessDeniedDetail) {
            $this->accessDeniedDetail->validate();
        }
        if (\is_array($this->gatewayInstanceList)) {
            Model::validateArray($this->gatewayInstanceList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->accessDeniedDetail) {
            $res['AccessDeniedDetail'] = null !== $this->accessDeniedDetail ? $this->accessDeniedDetail->toArray($noStream) : $this->accessDeniedDetail;
        }

        if (null !== $this->code) {
            $res['Code'] = $this->code;
        }

        if (null !== $this->errorMsg) {
            $res['ErrorMsg'] = $this->errorMsg;
        }

        if (null !== $this->gatewayInstanceList) {
            if (\is_array($this->gatewayInstanceList)) {
                $res['GatewayInstanceList'] = [];
                $n1 = 0;
                foreach ($this->gatewayInstanceList as $item1) {
                    $res['GatewayInstanceList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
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
        if (isset($map['AccessDeniedDetail'])) {
            $model->accessDeniedDetail = accessDeniedDetail::fromMap($map['AccessDeniedDetail']);
        }

        if (isset($map['Code'])) {
            $model->code = $map['Code'];
        }

        if (isset($map['ErrorMsg'])) {
            $model->errorMsg = $map['ErrorMsg'];
        }

        if (isset($map['GatewayInstanceList'])) {
            if (!empty($map['GatewayInstanceList'])) {
                $model->gatewayInstanceList = [];
                $n1 = 0;
                foreach ($map['GatewayInstanceList'] as $item1) {
                    $model->gatewayInstanceList[$n1] = gatewayInstanceList::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['Success'])) {
            $model->success = $map['Success'];
        }

        return $model;
    }
}
