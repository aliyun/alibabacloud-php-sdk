<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Aliding\V20230426\Models\ListDwsEventSubscriptionsResponseBody\items;

use AlibabaCloud\Dara\Model;

class items extends Model
{
    /**
     * @var string
     */
    public $cancelReason;

    /**
     * @var string
     */
    public $filterRule;

    /**
     * @var int
     */
    public $gmtCreate;

    /**
     * @var int
     */
    public $gmtModified;

    /**
     * @var string
     */
    public $state;
    protected $_name = [
        'cancelReason' => 'cancelReason',
        'filterRule' => 'filterRule',
        'gmtCreate' => 'gmtCreate',
        'gmtModified' => 'gmtModified',
        'state' => 'state',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->cancelReason) {
            $res['cancelReason'] = $this->cancelReason;
        }

        if (null !== $this->filterRule) {
            $res['filterRule'] = $this->filterRule;
        }

        if (null !== $this->gmtCreate) {
            $res['gmtCreate'] = $this->gmtCreate;
        }

        if (null !== $this->gmtModified) {
            $res['gmtModified'] = $this->gmtModified;
        }

        if (null !== $this->state) {
            $res['state'] = $this->state;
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
        if (isset($map['cancelReason'])) {
            $model->cancelReason = $map['cancelReason'];
        }

        if (isset($map['filterRule'])) {
            $model->filterRule = $map['filterRule'];
        }

        if (isset($map['gmtCreate'])) {
            $model->gmtCreate = $map['gmtCreate'];
        }

        if (isset($map['gmtModified'])) {
            $model->gmtModified = $map['gmtModified'];
        }

        if (isset($map['state'])) {
            $model->state = $map['state'];
        }

        return $model;
    }
}
