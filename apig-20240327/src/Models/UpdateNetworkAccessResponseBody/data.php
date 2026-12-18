<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\APIG\V20240327\Models\UpdateNetworkAccessResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\APIG\V20240327\Models\GatewayNetworkAccessOperation;

class data extends Model
{
    /**
     * @var GatewayNetworkAccessOperation
     */
    public $networkAccessOperation;
    protected $_name = [
        'networkAccessOperation' => 'networkAccessOperation',
    ];

    public function validate()
    {
        if (null !== $this->networkAccessOperation) {
            $this->networkAccessOperation->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->networkAccessOperation) {
            $res['networkAccessOperation'] = null !== $this->networkAccessOperation ? $this->networkAccessOperation->toArray($noStream) : $this->networkAccessOperation;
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
        if (isset($map['networkAccessOperation'])) {
            $model->networkAccessOperation = GatewayNetworkAccessOperation::fromMap($map['networkAccessOperation']);
        }

        return $model;
    }
}
