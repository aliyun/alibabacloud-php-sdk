<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\APIG\V20240327\Models;

use AlibabaCloud\Dara\Model;

class PreviewAiModelSourceModelEndpointsRequest extends Model
{
    /**
     * @var string
     */
    public $address;

    /**
     * @var string
     */
    public $gatewayId;

    /**
     * @var string[]
     */
    public $modelCardIds;

    /**
     * @var string[]
     */
    public $modelNames;

    /**
     * @var string
     */
    public $modelSourceId;

    /**
     * @var string
     */
    public $provider;

    /**
     * @var string
     */
    public $serviceId;
    protected $_name = [
        'address' => 'address',
        'gatewayId' => 'gatewayId',
        'modelCardIds' => 'modelCardIds',
        'modelNames' => 'modelNames',
        'modelSourceId' => 'modelSourceId',
        'provider' => 'provider',
        'serviceId' => 'serviceId',
    ];

    public function validate()
    {
        if (\is_array($this->modelCardIds)) {
            Model::validateArray($this->modelCardIds);
        }
        if (\is_array($this->modelNames)) {
            Model::validateArray($this->modelNames);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->address) {
            $res['address'] = $this->address;
        }

        if (null !== $this->gatewayId) {
            $res['gatewayId'] = $this->gatewayId;
        }

        if (null !== $this->modelCardIds) {
            if (\is_array($this->modelCardIds)) {
                $res['modelCardIds'] = [];
                $n1 = 0;
                foreach ($this->modelCardIds as $item1) {
                    $res['modelCardIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->modelNames) {
            if (\is_array($this->modelNames)) {
                $res['modelNames'] = [];
                $n1 = 0;
                foreach ($this->modelNames as $item1) {
                    $res['modelNames'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->modelSourceId) {
            $res['modelSourceId'] = $this->modelSourceId;
        }

        if (null !== $this->provider) {
            $res['provider'] = $this->provider;
        }

        if (null !== $this->serviceId) {
            $res['serviceId'] = $this->serviceId;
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
        if (isset($map['address'])) {
            $model->address = $map['address'];
        }

        if (isset($map['gatewayId'])) {
            $model->gatewayId = $map['gatewayId'];
        }

        if (isset($map['modelCardIds'])) {
            if (!empty($map['modelCardIds'])) {
                $model->modelCardIds = [];
                $n1 = 0;
                foreach ($map['modelCardIds'] as $item1) {
                    $model->modelCardIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['modelNames'])) {
            if (!empty($map['modelNames'])) {
                $model->modelNames = [];
                $n1 = 0;
                foreach ($map['modelNames'] as $item1) {
                    $model->modelNames[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['modelSourceId'])) {
            $model->modelSourceId = $map['modelSourceId'];
        }

        if (isset($map['provider'])) {
            $model->provider = $map['provider'];
        }

        if (isset($map['serviceId'])) {
            $model->serviceId = $map['serviceId'];
        }

        return $model;
    }
}
