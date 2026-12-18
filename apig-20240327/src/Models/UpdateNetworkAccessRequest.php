<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\APIG\V20240327\Models;

use AlibabaCloud\Dara\Model;

class UpdateNetworkAccessRequest extends Model
{
    /**
     * @var string
     */
    public $endpointSecurityGroupId;

    /**
     * @var string
     */
    public $expectedOperationId;

    /**
     * @var string
     */
    public $networkAccessType;
    protected $_name = [
        'endpointSecurityGroupId' => 'endpointSecurityGroupId',
        'expectedOperationId' => 'expectedOperationId',
        'networkAccessType' => 'networkAccessType',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->endpointSecurityGroupId) {
            $res['endpointSecurityGroupId'] = $this->endpointSecurityGroupId;
        }

        if (null !== $this->expectedOperationId) {
            $res['expectedOperationId'] = $this->expectedOperationId;
        }

        if (null !== $this->networkAccessType) {
            $res['networkAccessType'] = $this->networkAccessType;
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
        if (isset($map['endpointSecurityGroupId'])) {
            $model->endpointSecurityGroupId = $map['endpointSecurityGroupId'];
        }

        if (isset($map['expectedOperationId'])) {
            $model->expectedOperationId = $map['expectedOperationId'];
        }

        if (isset($map['networkAccessType'])) {
            $model->networkAccessType = $map['networkAccessType'];
        }

        return $model;
    }
}
