<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaIssueCheckResponseBody\data;

use AlibabaCloud\Dara\Model;

class booking extends Model
{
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
        'issuanceId' => 'issuanceId',
        'status' => 'status',
        'uniqueId' => 'uniqueId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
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
