<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\GetManagedCollectorResponseBody\collector\telemetry;

use AlibabaCloud\Dara\Model;

class metrics extends Model
{
    /**
     * @var string
     */
    public $deliveryStatus;

    /**
     * @var string
     */
    public $lastDeliveredAt;

    /**
     * @var string
     */
    public $reason;

    /**
     * @var string
     */
    public $store;
    protected $_name = [
        'deliveryStatus' => 'deliveryStatus',
        'lastDeliveredAt' => 'lastDeliveredAt',
        'reason' => 'reason',
        'store' => 'store',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->deliveryStatus) {
            $res['deliveryStatus'] = $this->deliveryStatus;
        }

        if (null !== $this->lastDeliveredAt) {
            $res['lastDeliveredAt'] = $this->lastDeliveredAt;
        }

        if (null !== $this->reason) {
            $res['reason'] = $this->reason;
        }

        if (null !== $this->store) {
            $res['store'] = $this->store;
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
        if (isset($map['deliveryStatus'])) {
            $model->deliveryStatus = $map['deliveryStatus'];
        }

        if (isset($map['lastDeliveredAt'])) {
            $model->lastDeliveredAt = $map['lastDeliveredAt'];
        }

        if (isset($map['reason'])) {
            $model->reason = $map['reason'];
        }

        if (isset($map['store'])) {
            $model->store = $map['store'];
        }

        return $model;
    }
}
