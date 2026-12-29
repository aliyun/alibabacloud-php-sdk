<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaBookResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaBookResponseBody\data\bookSpec\contact;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaBookResponseBody\data\bookSpec\roomSpecs;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaBookResponseBody\data\bookSpec\sellingRate;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaBookResponseBody\data\bookSpec\totalSearchRate;

class bookSpec extends Model
{
    /**
     * @var string
     */
    public $tracerId;

    /**
     * @var string
     */
    public $checkInDate;

    /**
     * @var string
     */
    public $checkOutDate;

    /**
     * @var contact
     */
    public $contact;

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
     * @var string
     */
    public $rateType;

    /**
     * @var roomSpecs[]
     */
    public $roomSpecs;

    /**
     * @var sellingRate
     */
    public $sellingRate;

    /**
     * @var totalSearchRate
     */
    public $totalSearchRate;

    /**
     * @var string
     */
    public $uniqueId;

    /**
     * @var bool
     */
    public $wifiIncluded;
    protected $_name = [
        'tracerId' => 'TracerId',
        'checkInDate' => 'checkInDate',
        'checkOutDate' => 'checkOutDate',
        'contact' => 'contact',
        'numAdults' => 'numAdults',
        'numChildren' => 'numChildren',
        'numRooms' => 'numRooms',
        'providerHotelId' => 'providerHotelId',
        'rateType' => 'rateType',
        'roomSpecs' => 'roomSpecs',
        'sellingRate' => 'sellingRate',
        'totalSearchRate' => 'totalSearchRate',
        'uniqueId' => 'uniqueId',
        'wifiIncluded' => 'wifiIncluded',
    ];

    public function validate()
    {
        if (null !== $this->contact) {
            $this->contact->validate();
        }
        if (\is_array($this->roomSpecs)) {
            Model::validateArray($this->roomSpecs);
        }
        if (null !== $this->sellingRate) {
            $this->sellingRate->validate();
        }
        if (null !== $this->totalSearchRate) {
            $this->totalSearchRate->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->tracerId) {
            $res['TracerId'] = $this->tracerId;
        }

        if (null !== $this->checkInDate) {
            $res['checkInDate'] = $this->checkInDate;
        }

        if (null !== $this->checkOutDate) {
            $res['checkOutDate'] = $this->checkOutDate;
        }

        if (null !== $this->contact) {
            $res['contact'] = null !== $this->contact ? $this->contact->toArray($noStream) : $this->contact;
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

        if (null !== $this->rateType) {
            $res['rateType'] = $this->rateType;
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

        if (null !== $this->sellingRate) {
            $res['sellingRate'] = null !== $this->sellingRate ? $this->sellingRate->toArray($noStream) : $this->sellingRate;
        }

        if (null !== $this->totalSearchRate) {
            $res['totalSearchRate'] = null !== $this->totalSearchRate ? $this->totalSearchRate->toArray($noStream) : $this->totalSearchRate;
        }

        if (null !== $this->uniqueId) {
            $res['uniqueId'] = $this->uniqueId;
        }

        if (null !== $this->wifiIncluded) {
            $res['wifiIncluded'] = $this->wifiIncluded;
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
        if (isset($map['TracerId'])) {
            $model->tracerId = $map['TracerId'];
        }

        if (isset($map['checkInDate'])) {
            $model->checkInDate = $map['checkInDate'];
        }

        if (isset($map['checkOutDate'])) {
            $model->checkOutDate = $map['checkOutDate'];
        }

        if (isset($map['contact'])) {
            $model->contact = contact::fromMap($map['contact']);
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

        if (isset($map['rateType'])) {
            $model->rateType = $map['rateType'];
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

        if (isset($map['sellingRate'])) {
            $model->sellingRate = sellingRate::fromMap($map['sellingRate']);
        }

        if (isset($map['totalSearchRate'])) {
            $model->totalSearchRate = totalSearchRate::fromMap($map['totalSearchRate']);
        }

        if (isset($map['uniqueId'])) {
            $model->uniqueId = $map['uniqueId'];
        }

        if (isset($map['wifiIncluded'])) {
            $model->wifiIncluded = $map['wifiIncluded'];
        }

        return $model;
    }
}
