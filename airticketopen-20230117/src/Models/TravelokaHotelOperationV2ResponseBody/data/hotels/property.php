<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\property\propertyCategorization;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\property\propertyCheckInOut;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\property\propertyDescription;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\property\propertyFacilities;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\property\propertyImages;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\property\propertyLocation;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\property\propertyName;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\property\propertyPaymentMethod;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\property\propertyStatistics;

class property extends Model
{
    /**
     * @var propertyCategorization
     */
    public $propertyCategorization;

    /**
     * @var propertyCheckInOut
     */
    public $propertyCheckInOut;

    /**
     * @var propertyDescription
     */
    public $propertyDescription;

    /**
     * @var propertyFacilities
     */
    public $propertyFacilities;

    /**
     * @var propertyImages[]
     */
    public $propertyImages;

    /**
     * @var propertyLocation
     */
    public $propertyLocation;

    /**
     * @var propertyName
     */
    public $propertyName;

    /**
     * @var propertyPaymentMethod
     */
    public $propertyPaymentMethod;

    /**
     * @var propertyStatistics
     */
    public $propertyStatistics;

    /**
     * @var string
     */
    public $providerPropertyId;

    /**
     * @var string
     */
    public $status;
    protected $_name = [
        'propertyCategorization' => 'propertyCategorization',
        'propertyCheckInOut' => 'propertyCheckInOut',
        'propertyDescription' => 'propertyDescription',
        'propertyFacilities' => 'propertyFacilities',
        'propertyImages' => 'propertyImages',
        'propertyLocation' => 'propertyLocation',
        'propertyName' => 'propertyName',
        'propertyPaymentMethod' => 'propertyPaymentMethod',
        'propertyStatistics' => 'propertyStatistics',
        'providerPropertyId' => 'providerPropertyId',
        'status' => 'status',
    ];

    public function validate()
    {
        if (null !== $this->propertyCategorization) {
            $this->propertyCategorization->validate();
        }
        if (null !== $this->propertyCheckInOut) {
            $this->propertyCheckInOut->validate();
        }
        if (null !== $this->propertyDescription) {
            $this->propertyDescription->validate();
        }
        if (null !== $this->propertyFacilities) {
            $this->propertyFacilities->validate();
        }
        if (\is_array($this->propertyImages)) {
            Model::validateArray($this->propertyImages);
        }
        if (null !== $this->propertyLocation) {
            $this->propertyLocation->validate();
        }
        if (null !== $this->propertyName) {
            $this->propertyName->validate();
        }
        if (null !== $this->propertyPaymentMethod) {
            $this->propertyPaymentMethod->validate();
        }
        if (null !== $this->propertyStatistics) {
            $this->propertyStatistics->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->propertyCategorization) {
            $res['propertyCategorization'] = null !== $this->propertyCategorization ? $this->propertyCategorization->toArray($noStream) : $this->propertyCategorization;
        }

        if (null !== $this->propertyCheckInOut) {
            $res['propertyCheckInOut'] = null !== $this->propertyCheckInOut ? $this->propertyCheckInOut->toArray($noStream) : $this->propertyCheckInOut;
        }

        if (null !== $this->propertyDescription) {
            $res['propertyDescription'] = null !== $this->propertyDescription ? $this->propertyDescription->toArray($noStream) : $this->propertyDescription;
        }

        if (null !== $this->propertyFacilities) {
            $res['propertyFacilities'] = null !== $this->propertyFacilities ? $this->propertyFacilities->toArray($noStream) : $this->propertyFacilities;
        }

        if (null !== $this->propertyImages) {
            if (\is_array($this->propertyImages)) {
                $res['propertyImages'] = [];
                $n1 = 0;
                foreach ($this->propertyImages as $item1) {
                    $res['propertyImages'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->propertyLocation) {
            $res['propertyLocation'] = null !== $this->propertyLocation ? $this->propertyLocation->toArray($noStream) : $this->propertyLocation;
        }

        if (null !== $this->propertyName) {
            $res['propertyName'] = null !== $this->propertyName ? $this->propertyName->toArray($noStream) : $this->propertyName;
        }

        if (null !== $this->propertyPaymentMethod) {
            $res['propertyPaymentMethod'] = null !== $this->propertyPaymentMethod ? $this->propertyPaymentMethod->toArray($noStream) : $this->propertyPaymentMethod;
        }

        if (null !== $this->propertyStatistics) {
            $res['propertyStatistics'] = null !== $this->propertyStatistics ? $this->propertyStatistics->toArray($noStream) : $this->propertyStatistics;
        }

        if (null !== $this->providerPropertyId) {
            $res['providerPropertyId'] = $this->providerPropertyId;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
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
        if (isset($map['propertyCategorization'])) {
            $model->propertyCategorization = propertyCategorization::fromMap($map['propertyCategorization']);
        }

        if (isset($map['propertyCheckInOut'])) {
            $model->propertyCheckInOut = propertyCheckInOut::fromMap($map['propertyCheckInOut']);
        }

        if (isset($map['propertyDescription'])) {
            $model->propertyDescription = propertyDescription::fromMap($map['propertyDescription']);
        }

        if (isset($map['propertyFacilities'])) {
            $model->propertyFacilities = propertyFacilities::fromMap($map['propertyFacilities']);
        }

        if (isset($map['propertyImages'])) {
            if (!empty($map['propertyImages'])) {
                $model->propertyImages = [];
                $n1 = 0;
                foreach ($map['propertyImages'] as $item1) {
                    $model->propertyImages[$n1] = propertyImages::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['propertyLocation'])) {
            $model->propertyLocation = propertyLocation::fromMap($map['propertyLocation']);
        }

        if (isset($map['propertyName'])) {
            $model->propertyName = propertyName::fromMap($map['propertyName']);
        }

        if (isset($map['propertyPaymentMethod'])) {
            $model->propertyPaymentMethod = propertyPaymentMethod::fromMap($map['propertyPaymentMethod']);
        }

        if (isset($map['propertyStatistics'])) {
            $model->propertyStatistics = propertyStatistics::fromMap($map['propertyStatistics']);
        }

        if (isset($map['providerPropertyId'])) {
            $model->providerPropertyId = $map['providerPropertyId'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        return $model;
    }
}
