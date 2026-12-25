<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Kvcachestore\V20260617\Models\GetPoolResponseBody;

use AlibabaCloud\Dara\Model;

class pool extends Model
{
    /**
     * @var string
     */
    public $accessEndpoint;

    /**
     * @var string
     */
    public $createTime;

    /**
     * @var string
     */
    public $description;

    /**
     * @var string[]
     */
    public $endpointServiceWhitelist;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $poolId;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $zoneId;
    protected $_name = [
        'accessEndpoint' => 'AccessEndpoint',
        'createTime' => 'CreateTime',
        'description' => 'Description',
        'endpointServiceWhitelist' => 'EndpointServiceWhitelist',
        'name' => 'Name',
        'poolId' => 'PoolId',
        'regionId' => 'RegionId',
        'status' => 'Status',
        'zoneId' => 'ZoneId',
    ];

    public function validate()
    {
        if (\is_array($this->endpointServiceWhitelist)) {
            Model::validateArray($this->endpointServiceWhitelist);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->accessEndpoint) {
            $res['AccessEndpoint'] = $this->accessEndpoint;
        }

        if (null !== $this->createTime) {
            $res['CreateTime'] = $this->createTime;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->endpointServiceWhitelist) {
            if (\is_array($this->endpointServiceWhitelist)) {
                $res['EndpointServiceWhitelist'] = [];
                $n1 = 0;
                foreach ($this->endpointServiceWhitelist as $item1) {
                    $res['EndpointServiceWhitelist'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->poolId) {
            $res['PoolId'] = $this->poolId;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->zoneId) {
            $res['ZoneId'] = $this->zoneId;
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
        if (isset($map['AccessEndpoint'])) {
            $model->accessEndpoint = $map['AccessEndpoint'];
        }

        if (isset($map['CreateTime'])) {
            $model->createTime = $map['CreateTime'];
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['EndpointServiceWhitelist'])) {
            if (!empty($map['EndpointServiceWhitelist'])) {
                $model->endpointServiceWhitelist = [];
                $n1 = 0;
                foreach ($map['EndpointServiceWhitelist'] as $item1) {
                    $model->endpointServiceWhitelist[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['PoolId'])) {
            $model->poolId = $map['PoolId'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['ZoneId'])) {
            $model->zoneId = $map['ZoneId'];
        }

        return $model;
    }
}
