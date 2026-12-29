<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Health\V20261215\Models\ListIncidentImpactResourcesResponseBody\data\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Health\V20261215\Models\ListIncidentImpactResourcesResponseBody\data\data\region\regionName;

class region extends Model
{
    /**
     * @var string
     */
    public $regionCode;

    /**
     * @var regionName
     */
    public $regionName;
    protected $_name = [
        'regionCode' => 'RegionCode',
        'regionName' => 'RegionName',
    ];

    public function validate()
    {
        if (null !== $this->regionName) {
            $this->regionName->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->regionCode) {
            $res['RegionCode'] = $this->regionCode;
        }

        if (null !== $this->regionName) {
            $res['RegionName'] = null !== $this->regionName ? $this->regionName->toArray($noStream) : $this->regionName;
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
        if (isset($map['RegionCode'])) {
            $model->regionCode = $map['RegionCode'];
        }

        if (isset($map['RegionName'])) {
            $model->regionName = regionName::fromMap($map['RegionName']);
        }

        return $model;
    }
}
