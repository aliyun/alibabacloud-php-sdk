<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Foasconsole\V20211028\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\BuyLxCommodityRequest\buyLxCommodityRequest;

class BuyLxCommodityRequest extends Model
{
    /**
     * @var buyLxCommodityRequest
     */
    public $buyLxCommodityRequest;
    protected $_name = [
        'buyLxCommodityRequest' => 'BuyLxCommodityRequest',
    ];

    public function validate()
    {
        if (null !== $this->buyLxCommodityRequest) {
            $this->buyLxCommodityRequest->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->buyLxCommodityRequest) {
            $res['BuyLxCommodityRequest'] = null !== $this->buyLxCommodityRequest ? $this->buyLxCommodityRequest->toArray($noStream) : $this->buyLxCommodityRequest;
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
        if (isset($map['BuyLxCommodityRequest'])) {
            $model->buyLxCommodityRequest = self::fromMap($map['BuyLxCommodityRequest']);
        }

        return $model;
    }
}
