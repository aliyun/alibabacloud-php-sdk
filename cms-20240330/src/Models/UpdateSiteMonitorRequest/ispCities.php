<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\UpdateSiteMonitorRequest;

use AlibabaCloud\Dara\Model;

class ispCities extends Model
{
    /**
     * @var string
     */
    public $city;

    /**
     * @var string
     */
    public $isp;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'city' => 'city',
        'isp' => 'isp',
        'type' => 'type',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->city) {
            $res['city'] = $this->city;
        }

        if (null !== $this->isp) {
            $res['isp'] = $this->isp;
        }

        if (null !== $this->type) {
            $res['type'] = $this->type;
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
        if (isset($map['city'])) {
            $model->city = $map['city'];
        }

        if (isset($map['isp'])) {
            $model->isp = $map['isp'];
        }

        if (isset($map['type'])) {
            $model->type = $map['type'];
        }

        return $model;
    }
}
