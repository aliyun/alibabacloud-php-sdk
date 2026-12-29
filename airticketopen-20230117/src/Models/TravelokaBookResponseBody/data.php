<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaBookResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaBookResponseBody\data\bookSpec;

class data extends Model
{
    /**
     * @var string
     */
    public $tracerId;

    /**
     * @var bookSpec
     */
    public $bookSpec;

    /**
     * @var string
     */
    public $bookingToken;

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
        'bookSpec' => 'bookSpec',
        'bookingToken' => 'bookingToken',
        'failureReason' => 'failureReason',
        'status' => 'status',
    ];

    public function validate()
    {
        if (null !== $this->bookSpec) {
            $this->bookSpec->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->tracerId) {
            $res['TracerId'] = $this->tracerId;
        }

        if (null !== $this->bookSpec) {
            $res['bookSpec'] = null !== $this->bookSpec ? $this->bookSpec->toArray($noStream) : $this->bookSpec;
        }

        if (null !== $this->bookingToken) {
            $res['bookingToken'] = $this->bookingToken;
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

        if (isset($map['bookSpec'])) {
            $model->bookSpec = bookSpec::fromMap($map['bookSpec']);
        }

        if (isset($map['bookingToken'])) {
            $model->bookingToken = $map['bookingToken'];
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
