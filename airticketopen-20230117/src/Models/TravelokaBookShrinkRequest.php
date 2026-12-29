<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models;

use AlibabaCloud\Dara\Model;

class TravelokaBookShrinkRequest extends Model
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
     * @var string
     */
    public $childrenAgesShrink;

    /**
     * @var string
     */
    public $contactShrink;

    /**
     * @var string
     */
    public $guestsShrink;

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
    public $roomSpecsShrink;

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
        'childrenAgesShrink' => 'childrenAges',
        'contactShrink' => 'contact',
        'guestsShrink' => 'guests',
        'numAdults' => 'numAdults',
        'numChildren' => 'numChildren',
        'numRooms' => 'numRooms',
        'providerHotelId' => 'providerHotelId',
        'roomSpecsShrink' => 'roomSpecs',
        'specialRequest' => 'specialRequest',
        'uniqueId' => 'uniqueId',
    ];

    public function validate()
    {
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

        if (null !== $this->childrenAgesShrink) {
            $res['childrenAges'] = $this->childrenAgesShrink;
        }

        if (null !== $this->contactShrink) {
            $res['contact'] = $this->contactShrink;
        }

        if (null !== $this->guestsShrink) {
            $res['guests'] = $this->guestsShrink;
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

        if (null !== $this->roomSpecsShrink) {
            $res['roomSpecs'] = $this->roomSpecsShrink;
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
            $model->childrenAgesShrink = $map['childrenAges'];
        }

        if (isset($map['contact'])) {
            $model->contactShrink = $map['contact'];
        }

        if (isset($map['guests'])) {
            $model->guestsShrink = $map['guests'];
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
            $model->roomSpecsShrink = $map['roomSpecs'];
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
