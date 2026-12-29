<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaIssueResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaIssueResponseBody\data\booking;

class data extends Model
{
    /**
     * @var string
     */
    public $tracerId;

    /**
     * @var booking
     */
    public $booking;

    /**
     * @var string
     */
    public $failureReason;

    /**
     * @var string
     */
    public $status;
    protected $_name = [
        'tracerId' => 'TracerId',
        'booking' => 'booking',
        'failureReason' => 'failureReason',
        'status' => 'status',
    ];

    public function validate()
    {
        if (null !== $this->booking) {
            $this->booking->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->tracerId) {
            $res['TracerId'] = $this->tracerId;
        }

        if (null !== $this->booking) {
            $res['booking'] = null !== $this->booking ? $this->booking->toArray($noStream) : $this->booking;
        }

        if (null !== $this->failureReason) {
            $res['failureReason'] = $this->failureReason;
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
        if (isset($map['TracerId'])) {
            $model->tracerId = $map['TracerId'];
        }

        if (isset($map['booking'])) {
            $model->booking = booking::fromMap($map['booking']);
        }

        if (isset($map['failureReason'])) {
            $model->failureReason = $map['failureReason'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        return $model;
    }
}
