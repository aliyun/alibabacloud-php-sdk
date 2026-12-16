<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models\GetAttackSurfaceStatisticsResponseBody\statistics;

use AlibabaCloud\Dara\Model;

class statusInfo extends Model
{
    /**
     * @var int
     */
    public $confirmedCnt;

    /**
     * @var int
     */
    public $unconfirmedCnt;

    /**
     * @var int
     */
    public $uninvestigatedCnt;
    protected $_name = [
        'confirmedCnt' => 'ConfirmedCnt',
        'unconfirmedCnt' => 'UnconfirmedCnt',
        'uninvestigatedCnt' => 'UninvestigatedCnt',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->confirmedCnt) {
            $res['ConfirmedCnt'] = $this->confirmedCnt;
        }

        if (null !== $this->unconfirmedCnt) {
            $res['UnconfirmedCnt'] = $this->unconfirmedCnt;
        }

        if (null !== $this->uninvestigatedCnt) {
            $res['UninvestigatedCnt'] = $this->uninvestigatedCnt;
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
        if (isset($map['ConfirmedCnt'])) {
            $model->confirmedCnt = $map['ConfirmedCnt'];
        }

        if (isset($map['UnconfirmedCnt'])) {
            $model->unconfirmedCnt = $map['UnconfirmedCnt'];
        }

        if (isset($map['UninvestigatedCnt'])) {
            $model->uninvestigatedCnt = $map['UninvestigatedCnt'];
        }

        return $model;
    }
}
