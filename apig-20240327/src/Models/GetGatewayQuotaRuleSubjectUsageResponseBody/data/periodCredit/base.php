<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\APIG\V20240327\Models\GetGatewayQuotaRuleSubjectUsageResponseBody\data\periodCredit;

use AlibabaCloud\Dara\Model;

class base extends Model
{
    /**
     * @var string
     */
    public $overage;

    /**
     * @var string
     */
    public $quota;

    /**
     * @var string
     */
    public $remaining;

    /**
     * @var string
     */
    public $used;
    protected $_name = [
        'overage' => 'overage',
        'quota' => 'quota',
        'remaining' => 'remaining',
        'used' => 'used',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->overage) {
            $res['overage'] = $this->overage;
        }

        if (null !== $this->quota) {
            $res['quota'] = $this->quota;
        }

        if (null !== $this->remaining) {
            $res['remaining'] = $this->remaining;
        }

        if (null !== $this->used) {
            $res['used'] = $this->used;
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
        if (isset($map['overage'])) {
            $model->overage = $map['overage'];
        }

        if (isset($map['quota'])) {
            $model->quota = $map['quota'];
        }

        if (isset($map['remaining'])) {
            $model->remaining = $map['remaining'];
        }

        if (isset($map['used'])) {
            $model->used = $map['used'];
        }

        return $model;
    }
}
