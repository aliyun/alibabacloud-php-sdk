<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models;

use AlibabaCloud\Dara\Model;

class TravelokaBookingSummaryRequest extends Model
{
    /**
     * @var string
     */
    public $availabilityToken;

    /**
     * @var string
     */
    public $bookingToken;

    /**
     * @var string
     */
    public $issuanceId;

    /**
     * @var string
     */
    public $uniqueId;
    protected $_name = [
        'availabilityToken' => 'availabilityToken',
        'bookingToken' => 'bookingToken',
        'issuanceId' => 'issuanceId',
        'uniqueId' => 'uniqueId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->availabilityToken) {
            $res['availabilityToken'] = $this->availabilityToken;
        }

        if (null !== $this->bookingToken) {
            $res['bookingToken'] = $this->bookingToken;
        }

        if (null !== $this->issuanceId) {
            $res['issuanceId'] = $this->issuanceId;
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
        if (isset($map['availabilityToken'])) {
            $model->availabilityToken = $map['availabilityToken'];
        }

        if (isset($map['bookingToken'])) {
            $model->bookingToken = $map['bookingToken'];
        }

        if (isset($map['issuanceId'])) {
            $model->issuanceId = $map['issuanceId'];
        }

        if (isset($map['uniqueId'])) {
            $model->uniqueId = $map['uniqueId'];
        }

        return $model;
    }
}
