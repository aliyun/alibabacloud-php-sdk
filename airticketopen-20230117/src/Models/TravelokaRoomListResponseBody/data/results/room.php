<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaRoomListResponseBody\data\results;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaRoomListResponseBody\data\results\room\beds;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaRoomListResponseBody\data\results\room\embeddedAssets;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaRoomListResponseBody\data\results\room\occupancyPolicy;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaRoomListResponseBody\data\results\room\size;

class room extends Model
{
    /**
     * @var beds[]
     */
    public $beds;

    /**
     * @var string
     */
    public $caption;

    /**
     * @var string
     */
    public $description;

    /**
     * @var embeddedAssets[]
     */
    public $embeddedAssets;

    /**
     * @var bool
     */
    public $hasTerrace;

    /**
     * @var string
     */
    public $hotelRoomType;

    /**
     * @var occupancyPolicy
     */
    public $occupancyPolicy;

    /**
     * @var string
     */
    public $providerHotelId;

    /**
     * @var string
     */
    public $providerHotelRoomId;

    /**
     * @var size
     */
    public $size;

    /**
     * @var string
     */
    public $smokingPreferences;

    /**
     * @var string
     */
    public $view;
    protected $_name = [
        'beds' => 'beds',
        'caption' => 'caption',
        'description' => 'description',
        'embeddedAssets' => 'embeddedAssets',
        'hasTerrace' => 'hasTerrace',
        'hotelRoomType' => 'hotelRoomType',
        'occupancyPolicy' => 'occupancyPolicy',
        'providerHotelId' => 'providerHotelId',
        'providerHotelRoomId' => 'providerHotelRoomId',
        'size' => 'size',
        'smokingPreferences' => 'smokingPreferences',
        'view' => 'view',
    ];

    public function validate()
    {
        if (\is_array($this->beds)) {
            Model::validateArray($this->beds);
        }
        if (\is_array($this->embeddedAssets)) {
            Model::validateArray($this->embeddedAssets);
        }
        if (null !== $this->occupancyPolicy) {
            $this->occupancyPolicy->validate();
        }
        if (null !== $this->size) {
            $this->size->validate();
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

        if (null !== $this->caption) {
            $res['caption'] = $this->caption;
        }

        if (null !== $this->description) {
            $res['description'] = $this->description;
        }

        if (null !== $this->embeddedAssets) {
            if (\is_array($this->embeddedAssets)) {
                $res['embeddedAssets'] = [];
                $n1 = 0;
                foreach ($this->embeddedAssets as $item1) {
                    $res['embeddedAssets'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->hasTerrace) {
            $res['hasTerrace'] = $this->hasTerrace;
        }

        if (null !== $this->hotelRoomType) {
            $res['hotelRoomType'] = $this->hotelRoomType;
        }

        if (null !== $this->occupancyPolicy) {
            $res['occupancyPolicy'] = null !== $this->occupancyPolicy ? $this->occupancyPolicy->toArray($noStream) : $this->occupancyPolicy;
        }

        if (null !== $this->providerHotelId) {
            $res['providerHotelId'] = $this->providerHotelId;
        }

        if (null !== $this->providerHotelRoomId) {
            $res['providerHotelRoomId'] = $this->providerHotelRoomId;
        }

        if (null !== $this->size) {
            $res['size'] = null !== $this->size ? $this->size->toArray($noStream) : $this->size;
        }

        if (null !== $this->smokingPreferences) {
            $res['smokingPreferences'] = $this->smokingPreferences;
        }

        if (null !== $this->view) {
            $res['view'] = $this->view;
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

        if (isset($map['caption'])) {
            $model->caption = $map['caption'];
        }

        if (isset($map['description'])) {
            $model->description = $map['description'];
        }

        if (isset($map['embeddedAssets'])) {
            if (!empty($map['embeddedAssets'])) {
                $model->embeddedAssets = [];
                $n1 = 0;
                foreach ($map['embeddedAssets'] as $item1) {
                    $model->embeddedAssets[$n1] = embeddedAssets::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['hasTerrace'])) {
            $model->hasTerrace = $map['hasTerrace'];
        }

        if (isset($map['hotelRoomType'])) {
            $model->hotelRoomType = $map['hotelRoomType'];
        }

        if (isset($map['occupancyPolicy'])) {
            $model->occupancyPolicy = occupancyPolicy::fromMap($map['occupancyPolicy']);
        }

        if (isset($map['providerHotelId'])) {
            $model->providerHotelId = $map['providerHotelId'];
        }

        if (isset($map['providerHotelRoomId'])) {
            $model->providerHotelRoomId = $map['providerHotelRoomId'];
        }

        if (isset($map['size'])) {
            $model->size = size::fromMap($map['size']);
        }

        if (isset($map['smokingPreferences'])) {
            $model->smokingPreferences = $map['smokingPreferences'];
        }

        if (isset($map['view'])) {
            $model->view = $map['view'];
        }

        return $model;
    }
}
