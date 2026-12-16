<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\APIG\V20240327\Models\UpdateModelTokenRateLimitResponseBody\data;

use AlibabaCloud\Dara\Model;

class consumerGroups extends Model
{
    /**
     * @var string
     */
    public $consumerGroupId;

    /**
     * @var int
     */
    public $tpm;
    protected $_name = [
        'consumerGroupId' => 'consumerGroupId',
        'tpm' => 'tpm',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->consumerGroupId) {
            $res['consumerGroupId'] = $this->consumerGroupId;
        }

        if (null !== $this->tpm) {
            $res['tpm'] = $this->tpm;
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
        if (isset($map['consumerGroupId'])) {
            $model->consumerGroupId = $map['consumerGroupId'];
        }

        if (isset($map['tpm'])) {
            $model->tpm = $map['tpm'];
        }

        return $model;
    }
}
