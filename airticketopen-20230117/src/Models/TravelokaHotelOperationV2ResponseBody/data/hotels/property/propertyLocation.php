<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\property;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\property\propertyLocation\address;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\property\propertyLocation\geoLocation;

class propertyLocation extends Model
{
    /**
     * @var address
     */
    public $address;

    /**
     * @var string
     */
    public $countryIso;

    /**
     * @var geoLocation
     */
    public $geoLocation;
    protected $_name = [
        'address' => 'address',
        'countryIso' => 'countryIso',
        'geoLocation' => 'geoLocation',
    ];

    public function validate()
    {
        if (null !== $this->address) {
            $this->address->validate();
        }
        if (null !== $this->geoLocation) {
            $this->geoLocation->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->address) {
            $res['address'] = null !== $this->address ? $this->address->toArray($noStream) : $this->address;
        }

        if (null !== $this->countryIso) {
            $res['countryIso'] = $this->countryIso;
        }

        if (null !== $this->geoLocation) {
            $res['geoLocation'] = null !== $this->geoLocation ? $this->geoLocation->toArray($noStream) : $this->geoLocation;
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
        if (isset($map['address'])) {
            $model->address = address::fromMap($map['address']);
        }

        if (isset($map['countryIso'])) {
            $model->countryIso = $map['countryIso'];
        }

        if (isset($map['geoLocation'])) {
            $model->geoLocation = geoLocation::fromMap($map['geoLocation']);
        }

        return $model;
    }
}
