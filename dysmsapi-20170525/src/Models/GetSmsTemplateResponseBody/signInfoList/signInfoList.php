<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dysmsapi\V20170525\Models\GetSmsTemplateResponseBody\signInfoList;

use AlibabaCloud\Dara\Model;

class signInfoList extends Model
{
    /**
     * @var string
     */
    public $saleSkuCode;

    /**
     * @var string
     */
    public $signName;

    /**
     * @var string
     */
    public $skuName;

    /**
     * @var int
     */
    public $skuStatus;
    protected $_name = [
        'saleSkuCode' => 'SaleSkuCode',
        'signName' => 'SignName',
        'skuName' => 'SkuName',
        'skuStatus' => 'SkuStatus',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->saleSkuCode) {
            $res['SaleSkuCode'] = $this->saleSkuCode;
        }

        if (null !== $this->signName) {
            $res['SignName'] = $this->signName;
        }

        if (null !== $this->skuName) {
            $res['SkuName'] = $this->skuName;
        }

        if (null !== $this->skuStatus) {
            $res['SkuStatus'] = $this->skuStatus;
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
        if (isset($map['SaleSkuCode'])) {
            $model->saleSkuCode = $map['SaleSkuCode'];
        }

        if (isset($map['SignName'])) {
            $model->signName = $map['SignName'];
        }

        if (isset($map['SkuName'])) {
            $model->skuName = $map['SkuName'];
        }

        if (isset($map['SkuStatus'])) {
            $model->skuStatus = $map['SkuStatus'];
        }

        return $model;
    }
}
