<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models\DescribeRegionsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sas\V20181203\Models\DataEndpointsValue;

class data extends Model
{
    /**
     * @var DataEndpointsValue[]
     */
    public $endpoints;

    /**
     * @var string
     */
    public $managementCenter;

    /**
     * @var string
     */
    public $regionId;
    protected $_name = [
        'endpoints' => 'Endpoints',
        'managementCenter' => 'ManagementCenter',
        'regionId' => 'RegionId',
    ];

    public function validate()
    {
        if (\is_array($this->endpoints)) {
            Model::validateArray($this->endpoints);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->endpoints) {
            if (\is_array($this->endpoints)) {
                $res['Endpoints'] = [];
                foreach ($this->endpoints as $key1 => $value1) {
                    $res['Endpoints'][$key1] = null !== $value1 ? $value1->toArray($noStream) : $value1;
                }
            }
        }

        if (null !== $this->managementCenter) {
            $res['ManagementCenter'] = $this->managementCenter;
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
        if (isset($map['Endpoints'])) {
            if (!empty($map['Endpoints'])) {
                $model->endpoints = [];
                foreach ($map['Endpoints'] as $key1 => $value1) {
                    $model->endpoints[$key1] = DataEndpointsValue::fromMap($value1);
                }
            }
        }

        if (isset($map['ManagementCenter'])) {
            $model->managementCenter = $map['ManagementCenter'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        return $model;
    }
}
