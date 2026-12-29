<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaBookRequest\contact;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaBookRequest\guests;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaBookRequest\roomSpecs;

class TravelokaBookRequest extends Model
{
    /**
     * @var string
     */
    public $checkInDate;

    /**
     * @var string
     */
    public $checkOutDate;

    /**
     * @var int[]
     */
    public $childrenAges;

    /**
     * @var contact
     */
    public $contact;

    /**
     * @var guests[]
     */
    public $guests;

    /**
     * @var int
     */
    public $numAdults;

    /**
     * @var int
     */
    public $numChildren;

    /**
     * @var int
     */
    public $numRooms;

    /**
     * @var string
     */
    public $providerHotelId;

    /**
     * @var roomSpecs[]
     */
    public $roomSpecs;

    /**
     * @var string
     */
    public $specialRequest;

    /**
     * @var string
     */
    public $uniqueId;
    protected $_name = [
        'checkInDate' => 'checkInDate',
        'checkOutDate' => 'checkOutDate',
        'childrenAges' => 'childrenAges',
        'contact' => 'contact',
        'guests' => 'guests',
        'numAdults' => 'numAdults',
        'numChildren' => 'numChildren',
        'numRooms' => 'numRooms',
        'providerHotelId' => 'providerHotelId',
        'roomSpecs' => 'roomSpecs',
        'specialRequest' => 'specialRequest',
        'uniqueId' => 'uniqueId',
    ];

    public function validate()
    {
        if (\is_array($this->childrenAges)) {
            Model::validateArray($this->childrenAges);
        }
        if (null !== $this->contact) {
            $this->contact->validate();
        }
        if (\is_array($this->guests)) {
            Model::validateArray($this->guests);
        }
        if (\is_array($this->roomSpecs)) {
            Model::validateArray($this->roomSpecs);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->checkInDate) {
            $res['checkInDate'] = $this->checkInDate;
        }

        if (null !== $this->checkOutDate) {
            $res['checkOutDate'] = $this->checkOutDate;
        }

        if (null !== $this->childrenAges) {
            if (\is_array($this->childrenAges)) {
                $res['childrenAges'] = [];
                $n1 = 0;
                foreach ($this->childrenAges as $item1) {
                    $res['childrenAges'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->contact) {
            $res['contact'] = null !== $this->contact ? $this->contact->toArray($noStream) : $this->contact;
        }

        if (null !== $this->guests) {
            if (\is_array($this->guests)) {
                $res['guests'] = [];
                $n1 = 0;
                foreach ($this->guests as $item1) {
                    $res['guests'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->numAdults) {
            $res['numAdults'] = $this->numAdults;
        }

        if (null !== $this->numChildren) {
            $res['numChildren'] = $this->numChildren;
        }

        if (null !== $this->numRooms) {
            $res['numRooms'] = $this->numRooms;
        }

        if (null !== $this->providerHotelId) {
            $res['providerHotelId'] = $this->providerHotelId;
        }

        if (null !== $this->roomSpecs) {
            if (\is_array($this->roomSpecs)) {
                $res['roomSpecs'] = [];
                $n1 = 0;
                foreach ($this->roomSpecs as $item1) {
                    $res['roomSpecs'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->specialRequest) {
            $res['specialRequest'] = $this->specialRequest;
        }

        if (null !== $this->uniqueId) {
            $res['uniqueId'] = $this->uniqueId;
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
        if (isset($map['checkInDate'])) {
            $model->checkInDate = $map['checkInDate'];
        }

        if (isset($map['checkOutDate'])) {
            $model->checkOutDate = $map['checkOutDate'];
        }

        if (isset($map['childrenAges'])) {
            if (!empty($map['childrenAges'])) {
                $model->childrenAges = [];
                $n1 = 0;
                foreach ($map['childrenAges'] as $item1) {
                    $model->childrenAges[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['contact'])) {
            $model->contact = contact::fromMap($map['contact']);
        }

        if (isset($map['guests'])) {
            if (!empty($map['guests'])) {
                $model->guests = [];
                $n1 = 0;
                foreach ($map['guests'] as $item1) {
                    $model->guests[$n1] = guests::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['numAdults'])) {
            $model->numAdults = $map['numAdults'];
        }

        if (isset($map['numChildren'])) {
            $model->numChildren = $map['numChildren'];
        }

        if (isset($map['numRooms'])) {
            $model->numRooms = $map['numRooms'];
        }

        if (isset($map['providerHotelId'])) {
            $model->providerHotelId = $map['providerHotelId'];
        }

        if (isset($map['roomSpecs'])) {
            if (!empty($map['roomSpecs'])) {
                $model->roomSpecs = [];
                $n1 = 0;
                foreach ($map['roomSpecs'] as $item1) {
                    $model->roomSpecs[$n1] = roomSpecs::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['specialRequest'])) {
            $model->specialRequest = $map['specialRequest'];
        }

        if (isset($map['uniqueId'])) {
            $model->uniqueId = $map['uniqueId'];
        }

        return $model;
    }
}
