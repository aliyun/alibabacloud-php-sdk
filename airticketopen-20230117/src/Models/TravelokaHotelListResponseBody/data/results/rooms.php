<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelListResponseBody\data\results;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelListResponseBody\data\results\rooms\beds;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelListResponseBody\data\results\rooms\occupancyPolicy;

class rooms extends Model
{
    /**
     * @var beds[]
     */
    public $beds;

    /**
     * @var occupancyPolicy
     */
    public $occupancyPolicy;

    /**
     * @var string
     */
    public $providerHotelRoomId;

    /**
     * @var string
     */
    public $rateType;
    protected $_name = [
        'beds' => 'beds',
        'occupancyPolicy' => 'occupancyPolicy',
        'providerHotelRoomId' => 'providerHotelRoomId',
        'rateType' => 'rateType',
    ];

    public function validate()
    {
        if (\is_array($this->beds)) {
            Model::validateArray($this->beds);
        }
        if (null !== $this->occupancyPolicy) {
            $this->occupancyPolicy->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->beds) {
            if (\is_array($this->beds)) {
                $res['beds'] = [];
                $n1 = 0;
                foreach ($this->beds as $item1) {
                    $res['beds'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->occupancyPolicy) {
            $res['occupancyPolicy'] = null !== $this->occupancyPolicy ? $this->occupancyPolicy->toArray($noStream) : $this->occupancyPolicy;
        }

        if (null !== $this->providerHotelRoomId) {
            $res['providerHotelRoomId'] = $this->providerHotelRoomId;
        }

        if (null !== $this->rateType) {
            $res['rateType'] = $this->rateType;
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
        if (isset($map['beds'])) {
            if (!empty($map['beds'])) {
                $model->beds = [];
                $n1 = 0;
                foreach ($map['beds'] as $item1) {
                    $model->beds[$n1] = beds::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['occupancyPolicy'])) {
            $model->occupancyPolicy = occupancyPolicy::fromMap($map['occupancyPolicy']);
        }

        if (isset($map['providerHotelRoomId'])) {
            $model->providerHotelRoomId = $map['providerHotelRoomId'];
        }

        if (isset($map['rateType'])) {
            $model->rateType = $map['rateType'];
        }

        return $model;
    }
}
