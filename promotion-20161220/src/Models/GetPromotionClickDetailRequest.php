<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Promotion\V20161220\Models;

use AlibabaCloud\Dara\Model;

class GetPromotionClickDetailRequest extends Model
{
    /**
     * @var string
     */
    public $channel;

    /**
     * @var string
     */
    public $needToDecrypt;
    protected $_name = [
        'channel' => 'channel',
        'needToDecrypt' => 'needToDecrypt',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->channel) {
            $res['channel'] = $this->channel;
        }

        if (null !== $this->needToDecrypt) {
            $res['needToDecrypt'] = $this->needToDecrypt;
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
        if (isset($map['channel'])) {
            $model->channel = $map['channel'];
        }

        if (isset($map['needToDecrypt'])) {
            $model->needToDecrypt = $map['needToDecrypt'];
        }

        return $model;
    }
}
