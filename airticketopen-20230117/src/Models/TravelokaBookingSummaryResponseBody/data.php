<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaBookingSummaryResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaBookingSummaryResponseBody\data\guests;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaBookingSummaryResponseBody\data\providerRoomBookingSummaryList;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaBookingSummaryResponseBody\data\totalRate;

class data extends Model
{
    /**
     * @var string
     */
    public $tracerId;

    /**
     * @var string
     */
    public $bookingToken;

    /**
     * @var guests[]
     */
    public $guests;

    /**
     * @var string
     */
    public $issuanceId;

    /**
     * @var string
     */
    public $providerHotelId;

    /**
     * @var providerRoomBookingSummaryList[]
     */
    public $providerRoomBookingSummaryList;

    /**
     * @var string
     */
    public $status;

    /**
     * @var totalRate
     */
    public $totalRate;

    /**
     * @var string
     */
    public $uniqueId;
    protected $_name = [
        'tracerId' => 'TracerId',
        'bookingToken' => 'bookingToken',
        'guests' => 'guests',
        'issuanceId' => 'issuanceId',
        'providerHotelId' => 'providerHotelId',
        'providerRoomBookingSummaryList' => 'providerRoomBookingSummaryList',
        'status' => 'status',
        'totalRate' => 'totalRate',
        'uniqueId' => 'uniqueId',
    ];

    public function validate()
    {
        if (\is_array($this->guests)) {
            Model::validateArray($this->guests);
        }
        if (\is_array($this->providerRoomBookingSummaryList)) {
            Model::validateArray($this->providerRoomBookingSummaryList);
        }
        if (null !== $this->totalRate) {
            $this->totalRate->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->tracerId) {
            $res['TracerId'] = $this->tracerId;
        }

        if (null !== $this->bookingToken) {
            $res['bookingToken'] = $this->bookingToken;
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

        if (null !== $this->issuanceId) {
            $res['issuanceId'] = $this->issuanceId;
        }

        if (null !== $this->providerHotelId) {
            $res['providerHotelId'] = $this->providerHotelId;
        }

        if (null !== $this->providerRoomBookingSummaryList) {
            if (\is_array($this->providerRoomBookingSummaryList)) {
                $res['providerRoomBookingSummaryList'] = [];
                $n1 = 0;
                foreach ($this->providerRoomBookingSummaryList as $item1) {
                    $res['providerRoomBookingSummaryList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->totalRate) {
            $res['totalRate'] = null !== $this->totalRate ? $this->totalRate->toArray($noStream) : $this->totalRate;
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
        if (isset($map['TracerId'])) {
            $model->tracerId = $map['TracerId'];
        }

        if (isset($map['bookingToken'])) {
            $model->bookingToken = $map['bookingToken'];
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

        if (isset($map['issuanceId'])) {
            $model->issuanceId = $map['issuanceId'];
        }

        if (isset($map['providerHotelId'])) {
            $model->providerHotelId = $map['providerHotelId'];
        }

        if (isset($map['providerRoomBookingSummaryList'])) {
            if (!empty($map['providerRoomBookingSummaryList'])) {
                $model->providerRoomBookingSummaryList = [];
                $n1 = 0;
                foreach ($map['providerRoomBookingSummaryList'] as $item1) {
                    $model->providerRoomBookingSummaryList[$n1] = providerRoomBookingSummaryList::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['totalRate'])) {
            $model->totalRate = totalRate::fromMap($map['totalRate']);
        }

        if (isset($map['uniqueId'])) {
            $model->uniqueId = $map['uniqueId'];
        }

        return $model;
    }
}
