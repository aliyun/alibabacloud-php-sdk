<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models\GetServiceEndpointResponseBody\data;

use AlibabaCloud\Dara\Model;

class sessionCapacity extends Model
{
    /**
     * @var int
     */
    public $currentInstances;

    /**
     * @var int
     */
    public $idleSessionSlots;

    /**
     * @var int
     */
    public $provisioningInstances;

    /**
     * @var int
     */
    public $readyInstances;
    protected $_name = [
        'currentInstances' => 'currentInstances',
        'idleSessionSlots' => 'idleSessionSlots',
        'provisioningInstances' => 'provisioningInstances',
        'readyInstances' => 'readyInstances',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->currentInstances) {
            $res['currentInstances'] = $this->currentInstances;
        }

        if (null !== $this->idleSessionSlots) {
            $res['idleSessionSlots'] = $this->idleSessionSlots;
        }

        if (null !== $this->provisioningInstances) {
            $res['provisioningInstances'] = $this->provisioningInstances;
        }

        if (null !== $this->readyInstances) {
            $res['readyInstances'] = $this->readyInstances;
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
        if (isset($map['currentInstances'])) {
            $model->currentInstances = $map['currentInstances'];
        }

        if (isset($map['idleSessionSlots'])) {
            $model->idleSessionSlots = $map['idleSessionSlots'];
        }

        if (isset($map['provisioningInstances'])) {
            $model->provisioningInstances = $map['provisioningInstances'];
        }

        if (isset($map['readyInstances'])) {
            $model->readyInstances = $map['readyInstances'];
        }

        return $model;
    }
}
