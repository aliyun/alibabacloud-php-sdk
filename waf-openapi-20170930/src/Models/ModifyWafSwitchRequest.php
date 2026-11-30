<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Wafopenapi\V20170930\Models;

use AlibabaCloud\Dara\Model;

class ModifyWafSwitchRequest extends Model
{
    /**
     * @var string
     */
    public $caller;

    /**
     * @var string
     */
    public $domain;

    /**
     * @var string
     */
    public $instanceId;

    /**
     * @var string
     */
    public $region;

    /**
     * @var int
     */
    public $resourceOwnerId;

    /**
     * @var int
     */
    public $serviceOn;
    protected $_name = [
        'caller' => 'Caller',
        'domain' => 'Domain',
        'instanceId' => 'InstanceId',
        'region' => 'Region',
        'resourceOwnerId' => 'ResourceOwnerId',
        'serviceOn' => 'ServiceOn',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->caller) {
            $res['Caller'] = $this->caller;
        }

        if (null !== $this->domain) {
            $res['Domain'] = $this->domain;
        }

        if (null !== $this->instanceId) {
            $res['InstanceId'] = $this->instanceId;
        }

        if (null !== $this->region) {
            $res['Region'] = $this->region;
        }

        if (null !== $this->resourceOwnerId) {
            $res['ResourceOwnerId'] = $this->resourceOwnerId;
        }

        if (null !== $this->serviceOn) {
            $res['ServiceOn'] = $this->serviceOn;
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
        if (isset($map['Caller'])) {
            $model->caller = $map['Caller'];
        }

        if (isset($map['Domain'])) {
            $model->domain = $map['Domain'];
        }

        if (isset($map['InstanceId'])) {
            $model->instanceId = $map['InstanceId'];
        }

        if (isset($map['Region'])) {
            $model->region = $map['Region'];
        }

        if (isset($map['ResourceOwnerId'])) {
            $model->resourceOwnerId = $map['ResourceOwnerId'];
        }

        if (isset($map['ServiceOn'])) {
            $model->serviceOn = $map['ServiceOn'];
        }

        return $model;
    }
}
