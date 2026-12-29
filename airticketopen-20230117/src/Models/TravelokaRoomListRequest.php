<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models;

use AlibabaCloud\Dara\Model;

class TravelokaRoomListRequest extends Model
{
    /**
     * @var int
     */
    public $accountNo;

    /**
     * @var string
     */
    public $availabilityToken;

    /**
     * @var bool
     */
    public $cache;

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
     * @var string
     */
    public $currency;

    /**
     * @var string
     */
    public $locale;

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
    public $providerHotelRoomId;

    /**
     * @var string[]
     */
    public $rateTypes;
    protected $_name = [
        'accountNo' => 'AccountNo',
        'availabilityToken' => 'availabilityToken',
        'cache' => 'cache',
        'checkInDate' => 'checkInDate',
        'checkOutDate' => 'checkOutDate',
        'childrenAges' => 'childrenAges',
        'currency' => 'currency',
        'locale' => 'locale',
        'numAdults' => 'numAdults',
        'numChildren' => 'numChildren',
        'numRooms' => 'numRooms',
        'providerHotelId' => 'providerHotelId',
        'providerHotelRoomId' => 'providerHotelRoomId',
        'rateTypes' => 'rateTypes',
    ];

    public function validate()
    {
        if (\is_array($this->childrenAges)) {
            Model::validateArray($this->childrenAges);
        }
        if (\is_array($this->rateTypes)) {
            Model::validateArray($this->rateTypes);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->accountNo) {
            $res['AccountNo'] = $this->accountNo;
        }

        if (null !== $this->availabilityToken) {
            $res['availabilityToken'] = $this->availabilityToken;
        }

        if (null !== $this->cache) {
            $res['cache'] = $this->cache;
        }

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

        if (null !== $this->currency) {
            $res['currency'] = $this->currency;
        }

        if (null !== $this->locale) {
            $res['locale'] = $this->locale;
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

        if (null !== $this->providerHotelRoomId) {
            $res['providerHotelRoomId'] = $this->providerHotelRoomId;
        }

        if (null !== $this->rateTypes) {
            if (\is_array($this->rateTypes)) {
                $res['rateTypes'] = [];
                $n1 = 0;
                foreach ($this->rateTypes as $item1) {
                    $res['rateTypes'][$n1] = $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['AccountNo'])) {
            $model->accountNo = $map['AccountNo'];
        }

        if (isset($map['availabilityToken'])) {
            $model->availabilityToken = $map['availabilityToken'];
        }

        if (isset($map['cache'])) {
            $model->cache = $map['cache'];
        }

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

        if (isset($map['currency'])) {
            $model->currency = $map['currency'];
        }

        if (isset($map['locale'])) {
            $model->locale = $map['locale'];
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

        if (isset($map['providerHotelRoomId'])) {
            $model->providerHotelRoomId = $map['providerHotelRoomId'];
        }

        if (isset($map['rateTypes'])) {
            if (!empty($map['rateTypes'])) {
                $model->rateTypes = [];
                $n1 = 0;
                foreach ($map['rateTypes'] as $item1) {
                    $model->rateTypes[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
