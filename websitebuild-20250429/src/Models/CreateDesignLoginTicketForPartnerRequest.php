<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class CreateDesignLoginTicketForPartnerRequest extends Model
{
    /**
     * @var string
     */
    public $deliveryFlowId;

    /**
     * @var string
     */
    public $designerId;

    /**
     * @var string
     */
    public $instanceId;

    /**
     * @var string
     */
    public $serviceBizId;
    protected $_name = [
        'deliveryFlowId' => 'DeliveryFlowId',
        'designerId' => 'DesignerId',
        'instanceId' => 'InstanceId',
        'serviceBizId' => 'ServiceBizId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->deliveryFlowId) {
            $res['DeliveryFlowId'] = $this->deliveryFlowId;
        }

        if (null !== $this->designerId) {
            $res['DesignerId'] = $this->designerId;
        }

        if (null !== $this->instanceId) {
            $res['InstanceId'] = $this->instanceId;
        }

        if (null !== $this->serviceBizId) {
            $res['ServiceBizId'] = $this->serviceBizId;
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
        if (isset($map['DeliveryFlowId'])) {
            $model->deliveryFlowId = $map['DeliveryFlowId'];
        }

        if (isset($map['DesignerId'])) {
            $model->designerId = $map['DesignerId'];
        }

        if (isset($map['InstanceId'])) {
            $model->instanceId = $map['InstanceId'];
        }

        if (isset($map['ServiceBizId'])) {
            $model->serviceBizId = $map['ServiceBizId'];
        }

        return $model;
    }
}
