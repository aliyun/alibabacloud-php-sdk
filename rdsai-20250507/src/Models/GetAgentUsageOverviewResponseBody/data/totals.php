<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\RdsAi\V20250507\Models\GetAgentUsageOverviewResponseBody\data;

use AlibabaCloud\Dara\Model;

class totals extends Model
{
    /**
     * @var string
     */
    public $free;

    /**
     * @var string
     */
    public $included;

    /**
     * @var string
     */
    public $postpay;
    protected $_name = [
        'free' => 'Free',
        'included' => 'Included',
        'postpay' => 'Postpay',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->free) {
            $res['Free'] = $this->free;
        }

        if (null !== $this->included) {
            $res['Included'] = $this->included;
        }

        if (null !== $this->postpay) {
            $res['Postpay'] = $this->postpay;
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
        if (isset($map['Free'])) {
            $model->free = $map['Free'];
        }

        if (isset($map['Included'])) {
            $model->included = $map['Included'];
        }

        if (isset($map['Postpay'])) {
            $model->postpay = $map['Postpay'];
        }

        return $model;
    }
}
