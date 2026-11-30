<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Wafopenapi\V20170930\Models;

use AlibabaCloud\Dara\Model;

class AppOpenAckRequest extends Model
{
    /**
     * @var string
     */
    public $ack;

    /**
     * @var string
     */
    public $appName;

    /**
     * @var string
     */
    public $asyncMethod;

    /**
     * @var string
     */
    public $region;

    /**
     * @var int
     */
    public $resourceOwnerId;

    /**
     * @var string
     */
    public $serviceId;
    protected $_name = [
        'ack' => 'Ack',
        'appName' => 'AppName',
        'asyncMethod' => 'AsyncMethod',
        'region' => 'Region',
        'resourceOwnerId' => 'ResourceOwnerId',
        'serviceId' => 'ServiceId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->ack) {
            $res['Ack'] = $this->ack;
        }

        if (null !== $this->appName) {
            $res['AppName'] = $this->appName;
        }

        if (null !== $this->asyncMethod) {
            $res['AsyncMethod'] = $this->asyncMethod;
        }

        if (null !== $this->region) {
            $res['Region'] = $this->region;
        }

        if (null !== $this->resourceOwnerId) {
            $res['ResourceOwnerId'] = $this->resourceOwnerId;
        }

        if (null !== $this->serviceId) {
            $res['ServiceId'] = $this->serviceId;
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
        if (isset($map['Ack'])) {
            $model->ack = $map['Ack'];
        }

        if (isset($map['AppName'])) {
            $model->appName = $map['AppName'];
        }

        if (isset($map['AsyncMethod'])) {
            $model->asyncMethod = $map['AsyncMethod'];
        }

        if (isset($map['Region'])) {
            $model->region = $map['Region'];
        }

        if (isset($map['ResourceOwnerId'])) {
            $model->resourceOwnerId = $map['ResourceOwnerId'];
        }

        if (isset($map['ServiceId'])) {
            $model->serviceId = $map['ServiceId'];
        }

        return $model;
    }
}
