<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Kvcachestore\V20260617\Models;

use AlibabaCloud\Dara\Model;

class AddPoolEndpointServiceWhitelistUidsRequest extends Model
{
    /**
     * @var string[]
     */
    public $endpointServiceWhitelistUids;

    /**
     * @var string
     */
    public $poolId;

    /**
     * @var string
     */
    public $regionId;
    protected $_name = [
        'endpointServiceWhitelistUids' => 'EndpointServiceWhitelistUids',
        'poolId' => 'PoolId',
        'regionId' => 'RegionId',
    ];

    public function validate()
    {
        if (\is_array($this->endpointServiceWhitelistUids)) {
            Model::validateArray($this->endpointServiceWhitelistUids);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->endpointServiceWhitelistUids) {
            if (\is_array($this->endpointServiceWhitelistUids)) {
                $res['EndpointServiceWhitelistUids'] = [];
                $n1 = 0;
                foreach ($this->endpointServiceWhitelistUids as $item1) {
                    $res['EndpointServiceWhitelistUids'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->poolId) {
            $res['PoolId'] = $this->poolId;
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
        if (isset($map['EndpointServiceWhitelistUids'])) {
            if (!empty($map['EndpointServiceWhitelistUids'])) {
                $model->endpointServiceWhitelistUids = [];
                $n1 = 0;
                foreach ($map['EndpointServiceWhitelistUids'] as $item1) {
                    $model->endpointServiceWhitelistUids[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['PoolId'])) {
            $model->poolId = $map['PoolId'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        return $model;
    }
}
