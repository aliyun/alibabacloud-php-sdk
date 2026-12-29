<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaBookingSummaryResponseBody\data\providerRoomBookingSummaryList\mealPlan;

use AlibabaCloud\Dara\Model;

class pax extends Model
{
    /**
     * @var int
     */
    public $adults;
    protected $_name = [
        'adults' => 'adults',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->adults) {
            $res['adults'] = $this->adults;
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
        if (isset($map['adults'])) {
            $model->adults = $map['adults'];
        }

        return $model;
    }
}
