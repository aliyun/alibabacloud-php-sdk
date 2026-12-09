<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cloudauthintl\V20220809\Models;

use AlibabaCloud\Dara\Model;

class AddressVerifyProRequest extends Model
{
    /**
     * @var string
     */
    public $allowedCountry;

    /**
     * @var string
     */
    public $deviceToken;

    /**
     * @var string
     */
    public $productCode;
    protected $_name = [
        'allowedCountry' => 'AllowedCountry',
        'deviceToken' => 'DeviceToken',
        'productCode' => 'ProductCode',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->allowedCountry) {
            $res['AllowedCountry'] = $this->allowedCountry;
        }

        if (null !== $this->deviceToken) {
            $res['DeviceToken'] = $this->deviceToken;
        }

        if (null !== $this->productCode) {
            $res['ProductCode'] = $this->productCode;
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
        if (isset($map['AllowedCountry'])) {
            $model->allowedCountry = $map['AllowedCountry'];
        }

        if (isset($map['DeviceToken'])) {
            $model->deviceToken = $map['DeviceToken'];
        }

        if (isset($map['ProductCode'])) {
            $model->productCode = $map['ProductCode'];
        }

        return $model;
    }
}
