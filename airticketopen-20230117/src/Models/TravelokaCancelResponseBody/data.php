<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaCancelResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var string
     */
    public $tracerId;

    /**
     * @var string[]
     */
    public $failedRoomBookingIds;

    /**
     * @var string
     */
    public $issuanceId;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $uniqueId;
    protected $_name = [
        'tracerId' => 'TracerId',
        'failedRoomBookingIds' => 'failedRoomBookingIds',
        'issuanceId' => 'issuanceId',
        'status' => 'status',
        'uniqueId' => 'uniqueId',
    ];

    public function validate()
    {
        if (\is_array($this->failedRoomBookingIds)) {
            Model::validateArray($this->failedRoomBookingIds);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->tracerId) {
            $res['TracerId'] = $this->tracerId;
        }

        if (null !== $this->failedRoomBookingIds) {
            if (\is_array($this->failedRoomBookingIds)) {
                $res['failedRoomBookingIds'] = [];
                $n1 = 0;
                foreach ($this->failedRoomBookingIds as $item1) {
                    $res['failedRoomBookingIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->issuanceId) {
            $res['issuanceId'] = $this->issuanceId;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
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

        if (isset($map['failedRoomBookingIds'])) {
            if (!empty($map['failedRoomBookingIds'])) {
                $model->failedRoomBookingIds = [];
                $n1 = 0;
                foreach ($map['failedRoomBookingIds'] as $item1) {
                    $model->failedRoomBookingIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['issuanceId'])) {
            $model->issuanceId = $map['issuanceId'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['uniqueId'])) {
            $model->uniqueId = $map['uniqueId'];
        }

        return $model;
    }
}
