<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelListResponseBody\data\results\hotelInventory;

use AlibabaCloud\Dara\Model;

class providerOriginalRate extends Model
{
    /**
     * @var float
     */
    public $fees;

    /**
     * @var float
     */
    public $taxes;

    /**
     * @var float
     */
    public $totalFare;
    protected $_name = [
        'fees' => 'fees',
        'taxes' => 'taxes',
        'totalFare' => 'totalFare',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->fees) {
            $res['fees'] = $this->fees;
        }

        if (null !== $this->taxes) {
            $res['taxes'] = $this->taxes;
        }

        if (null !== $this->totalFare) {
            $res['totalFare'] = $this->totalFare;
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
        if (isset($map['fees'])) {
            $model->fees = $map['fees'];
        }

        if (isset($map['taxes'])) {
            $model->taxes = $map['taxes'];
        }

        if (isset($map['totalFare'])) {
            $model->totalFare = $map['totalFare'];
        }

        return $model;
    }
}
