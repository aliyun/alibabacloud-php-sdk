<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models;

use AlibabaCloud\Dara\Model;

class TravelokaBulkRoomListShrinkRequest extends Model
{
    /**
     * @var bool
     */
    public $cache;

    /**
     * @var bool
     */
    public $cheapestOnly;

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
    public $currency;

    /**
     * @var string
     */
    public $hotelRatePlanType;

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
    public $providerHotelIdsShrink;

    /**
     * @var string
     */
    public $rateTypesShrink;

    /**
     * @var string
     */
    public $sourceMarket;
    protected $_name = [
        'cache' => 'cache',
        'cheapestOnly' => 'cheapestOnly',
        'checkInDate' => 'checkInDate',
        'checkOutDate' => 'checkOutDate',
        'childrenAgesShrink' => 'childrenAges',
        'currency' => 'currency',
        'hotelRatePlanType' => 'hotelRatePlanType',
        'locale' => 'locale',
        'numAdults' => 'numAdults',
        'numChildren' => 'numChildren',
        'numRooms' => 'numRooms',
        'providerHotelIdsShrink' => 'providerHotelIds',
        'rateTypesShrink' => 'rateTypes',
        'sourceMarket' => 'sourceMarket',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->cache) {
            $res['cache'] = $this->cache;
        }

        if (null !== $this->cheapestOnly) {
            $res['cheapestOnly'] = $this->cheapestOnly;
        }

        if (null !== $this->checkInDate) {
            $res['checkInDate'] = $this->checkInDate;
        }

        if (null !== $this->checkOutDate) {
            $res['checkOutDate'] = $this->checkOutDate;
        }

        if (null !== $this->childrenAgesShrink) {
            $res['childrenAges'] = $this->childrenAgesShrink;
        }

        if (null !== $this->currency) {
            $res['currency'] = $this->currency;
        }

        if (null !== $this->hotelRatePlanType) {
            $res['hotelRatePlanType'] = $this->hotelRatePlanType;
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

        if (null !== $this->providerHotelIdsShrink) {
            $res['providerHotelIds'] = $this->providerHotelIdsShrink;
        }

        if (null !== $this->rateTypesShrink) {
            $res['rateTypes'] = $this->rateTypesShrink;
        }

        if (null !== $this->sourceMarket) {
            $res['sourceMarket'] = $this->sourceMarket;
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
        if (isset($map['cache'])) {
            $model->cache = $map['cache'];
        }

        if (isset($map['cheapestOnly'])) {
            $model->cheapestOnly = $map['cheapestOnly'];
        }

        if (isset($map['checkInDate'])) {
            $model->checkInDate = $map['checkInDate'];
        }

        if (isset($map['checkOutDate'])) {
            $model->checkOutDate = $map['checkOutDate'];
        }

        if (isset($map['childrenAges'])) {
            $model->childrenAgesShrink = $map['childrenAges'];
        }

        if (isset($map['currency'])) {
            $model->currency = $map['currency'];
        }

        if (isset($map['hotelRatePlanType'])) {
            $model->hotelRatePlanType = $map['hotelRatePlanType'];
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

        if (isset($map['providerHotelIds'])) {
            $model->providerHotelIdsShrink = $map['providerHotelIds'];
        }

        if (isset($map['rateTypes'])) {
            $model->rateTypesShrink = $map['rateTypes'];
        }

        if (isset($map['sourceMarket'])) {
            $model->sourceMarket = $map['sourceMarket'];
        }

        return $model;
    }
}
