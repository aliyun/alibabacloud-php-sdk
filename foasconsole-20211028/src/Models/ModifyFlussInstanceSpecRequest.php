<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Foasconsole\V20211028\Models;

use AlibabaCloud\Dara\Model;

class ModifyFlussInstanceSpecRequest extends Model
{
    /**
     * @var FlussResourceSpec
     */
    public $flussResourceSpec;

    /**
     * @var string
     */
    public $instanceId;

    /**
     * @var string
     */
    public $promotionCode;

    /**
     * @var string
     */
    public $region;

    /**
     * @var bool
     */
    public $usePromotionCode;
    protected $_name = [
        'flussResourceSpec' => 'FlussResourceSpec',
        'instanceId' => 'InstanceId',
        'promotionCode' => 'PromotionCode',
        'region' => 'Region',
        'usePromotionCode' => 'UsePromotionCode',
    ];

    public function validate()
    {
        if (null !== $this->flussResourceSpec) {
            $this->flussResourceSpec->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->flussResourceSpec) {
            $res['FlussResourceSpec'] = null !== $this->flussResourceSpec ? $this->flussResourceSpec->toArray($noStream) : $this->flussResourceSpec;
        }

        if (null !== $this->instanceId) {
            $res['InstanceId'] = $this->instanceId;
        }

        if (null !== $this->promotionCode) {
            $res['PromotionCode'] = $this->promotionCode;
        }

        if (null !== $this->region) {
            $res['Region'] = $this->region;
        }

        if (null !== $this->usePromotionCode) {
            $res['UsePromotionCode'] = $this->usePromotionCode;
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
        if (isset($map['FlussResourceSpec'])) {
            $model->flussResourceSpec = FlussResourceSpec::fromMap($map['FlussResourceSpec']);
        }

        if (isset($map['InstanceId'])) {
            $model->instanceId = $map['InstanceId'];
        }

        if (isset($map['PromotionCode'])) {
            $model->promotionCode = $map['PromotionCode'];
        }

        if (isset($map['Region'])) {
            $model->region = $map['Region'];
        }

        if (isset($map['UsePromotionCode'])) {
            $model->usePromotionCode = $map['UsePromotionCode'];
        }

        return $model;
    }
}
