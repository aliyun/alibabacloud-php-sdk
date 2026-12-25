<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Kvcachestore\V20260617\Models;

use AlibabaCloud\Dara\Model;

class DeleteEndpointRequest extends Model
{
    /**
     * @var string
     */
    public $poolId;

    /**
     * @var string
     */
    public $privatelinkEndpointId;

    /**
     * @var string
     */
    public $regionId;
    protected $_name = [
        'poolId' => 'PoolId',
        'privatelinkEndpointId' => 'PrivatelinkEndpointId',
        'regionId' => 'RegionId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->poolId) {
            $res['PoolId'] = $this->poolId;
        }

        if (null !== $this->privatelinkEndpointId) {
            $res['PrivatelinkEndpointId'] = $this->privatelinkEndpointId;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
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
        if (isset($map['PoolId'])) {
            $model->poolId = $map['PoolId'];
        }

        if (isset($map['PrivatelinkEndpointId'])) {
            $model->privatelinkEndpointId = $map['PrivatelinkEndpointId'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        return $model;
    }
}
