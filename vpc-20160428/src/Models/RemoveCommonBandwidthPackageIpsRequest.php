<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Vpc\V20160428\Models;

use AlibabaCloud\Dara\Model;

class RemoveCommonBandwidthPackageIpsRequest extends Model
{
    /**
     * @var string
     */
    public $bandwidthPackageId;

    /**
     * @var string
     */
    public $clientToken;

    /**
     * @var string[]
     */
    public $ipInstanceIds;

    /**
     * @var string
     */
    public $ipType;

    /**
     * @var string
     */
    public $regionId;
    protected $_name = [
        'bandwidthPackageId' => 'BandwidthPackageId',
        'clientToken' => 'ClientToken',
        'ipInstanceIds' => 'IpInstanceIds',
        'ipType' => 'IpType',
        'regionId' => 'RegionId',
    ];

    public function validate()
    {
        if (\is_array($this->ipInstanceIds)) {
            Model::validateArray($this->ipInstanceIds);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->bandwidthPackageId) {
            $res['BandwidthPackageId'] = $this->bandwidthPackageId;
        }

        if (null !== $this->clientToken) {
            $res['ClientToken'] = $this->clientToken;
        }

        if (null !== $this->ipInstanceIds) {
            if (\is_array($this->ipInstanceIds)) {
                $res['IpInstanceIds'] = [];
                $n1 = 0;
                foreach ($this->ipInstanceIds as $item1) {
                    $res['IpInstanceIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->ipType) {
            $res['IpType'] = $this->ipType;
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
        if (isset($map['BandwidthPackageId'])) {
            $model->bandwidthPackageId = $map['BandwidthPackageId'];
        }

        if (isset($map['ClientToken'])) {
            $model->clientToken = $map['ClientToken'];
        }

        if (isset($map['IpInstanceIds'])) {
            if (!empty($map['IpInstanceIds'])) {
                $model->ipInstanceIds = [];
                $n1 = 0;
                foreach ($map['IpInstanceIds'] as $item1) {
                    $model->ipInstanceIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['IpType'])) {
            $model->ipType = $map['IpType'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        return $model;
    }
}
