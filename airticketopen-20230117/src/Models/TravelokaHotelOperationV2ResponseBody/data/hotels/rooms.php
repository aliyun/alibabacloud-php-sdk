<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\rooms\roomFacilities;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\rooms\roomImages;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\rooms\roomLayouts;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\rooms\roomOccupancies;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\rooms\roomSize;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\rooms\roomView;

class rooms extends Model
{
    /**
     * @var string
     */
    public $providerPropertyId;

    /**
     * @var string
     */
    public $providerRoomId;

    /**
     * @var string
     */
    public $roomDescription;

    /**
     * @var roomFacilities[]
     */
    public $roomFacilities;

    /**
     * @var roomImages[]
     */
    public $roomImages;

    /**
     * @var roomLayouts[]
     */
    public $roomLayouts;

    /**
     * @var string
     */
    public $roomName;

    /**
     * @var roomOccupancies
     */
    public $roomOccupancies;

    /**
     * @var roomSize
     */
    public $roomSize;

    /**
     * @var roomView
     */
    public $roomView;

    /**
     * @var string
     */
    public $status;
    protected $_name = [
        'providerPropertyId' => 'providerPropertyId',
        'providerRoomId' => 'providerRoomId',
        'roomDescription' => 'roomDescription',
        'roomFacilities' => 'roomFacilities',
        'roomImages' => 'roomImages',
        'roomLayouts' => 'roomLayouts',
        'roomName' => 'roomName',
        'roomOccupancies' => 'roomOccupancies',
        'roomSize' => 'roomSize',
        'roomView' => 'roomView',
        'status' => 'status',
    ];

    public function validate()
    {
        if (\is_array($this->roomFacilities)) {
            Model::validateArray($this->roomFacilities);
        }
        if (\is_array($this->roomImages)) {
            Model::validateArray($this->roomImages);
        }
        if (\is_array($this->roomLayouts)) {
            Model::validateArray($this->roomLayouts);
        }
        if (null !== $this->roomOccupancies) {
            $this->roomOccupancies->validate();
        }
        if (null !== $this->roomSize) {
            $this->roomSize->validate();
        }
        if (null !== $this->roomView) {
            $this->roomView->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->providerPropertyId) {
            $res['providerPropertyId'] = $this->providerPropertyId;
        }

        if (null !== $this->providerRoomId) {
            $res['providerRoomId'] = $this->providerRoomId;
        }

        if (null !== $this->roomDescription) {
            $res['roomDescription'] = $this->roomDescription;
        }

        if (null !== $this->roomFacilities) {
            if (\is_array($this->roomFacilities)) {
                $res['roomFacilities'] = [];
                $n1 = 0;
                foreach ($this->roomFacilities as $item1) {
                    $res['roomFacilities'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->roomImages) {
            if (\is_array($this->roomImages)) {
                $res['roomImages'] = [];
                $n1 = 0;
                foreach ($this->roomImages as $item1) {
                    $res['roomImages'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->roomLayouts) {
            if (\is_array($this->roomLayouts)) {
                $res['roomLayouts'] = [];
                $n1 = 0;
                foreach ($this->roomLayouts as $item1) {
                    $res['roomLayouts'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->roomName) {
            $res['roomName'] = $this->roomName;
        }

        if (null !== $this->roomOccupancies) {
            $res['roomOccupancies'] = null !== $this->roomOccupancies ? $this->roomOccupancies->toArray($noStream) : $this->roomOccupancies;
        }

        if (null !== $this->roomSize) {
            $res['roomSize'] = null !== $this->roomSize ? $this->roomSize->toArray($noStream) : $this->roomSize;
        }

        if (null !== $this->roomView) {
            $res['roomView'] = null !== $this->roomView ? $this->roomView->toArray($noStream) : $this->roomView;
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
        if (isset($map['providerPropertyId'])) {
            $model->providerPropertyId = $map['providerPropertyId'];
        }

        if (isset($map['providerRoomId'])) {
            $model->providerRoomId = $map['providerRoomId'];
        }

        if (isset($map['roomDescription'])) {
            $model->roomDescription = $map['roomDescription'];
        }

        if (isset($map['roomFacilities'])) {
            if (!empty($map['roomFacilities'])) {
                $model->roomFacilities = [];
                $n1 = 0;
                foreach ($map['roomFacilities'] as $item1) {
                    $model->roomFacilities[$n1] = roomFacilities::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['roomImages'])) {
            if (!empty($map['roomImages'])) {
                $model->roomImages = [];
                $n1 = 0;
                foreach ($map['roomImages'] as $item1) {
                    $model->roomImages[$n1] = roomImages::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['roomLayouts'])) {
            if (!empty($map['roomLayouts'])) {
                $model->roomLayouts = [];
                $n1 = 0;
                foreach ($map['roomLayouts'] as $item1) {
                    $model->roomLayouts[$n1] = roomLayouts::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['roomName'])) {
            $model->roomName = $map['roomName'];
        }

        if (isset($map['roomOccupancies'])) {
            $model->roomOccupancies = roomOccupancies::fromMap($map['roomOccupancies']);
        }

        if (isset($map['roomSize'])) {
            $model->roomSize = roomSize::fromMap($map['roomSize']);
        }

        if (isset($map['roomView'])) {
            $model->roomView = roomView::fromMap($map['roomView']);
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        return $model;
    }
}
