<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\GetSiteMonitorResponseBody\siteMonitor;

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
    public $cityName;

    /**
     * @var string
     */
    public $isp;

    /**
     * @var string
     */
    public $ispName;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'city' => 'city',
        'cityName' => 'cityName',
        'isp' => 'isp',
        'ispName' => 'ispName',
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

        if (null !== $this->cityName) {
            $res['cityName'] = $this->cityName;
        }

        if (null !== $this->isp) {
            $res['isp'] = $this->isp;
        }

        if (null !== $this->ispName) {
            $res['ispName'] = $this->ispName;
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

        if (isset($map['cityName'])) {
            $model->cityName = $map['cityName'];
        }

        if (isset($map['isp'])) {
            $model->isp = $map['isp'];
        }

        if (isset($map['ispName'])) {
            $model->ispName = $map['ispName'];
        }

        if (isset($map['type'])) {
            $model->type = $map['type'];
        }

        return $model;
    }
}
