<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaBookingSummaryResponseBody\data\providerRoomBookingSummaryList;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaBookingSummaryResponseBody\data\providerRoomBookingSummaryList\mealPlan\pax;

class mealPlan extends Model
{
    /**
     * @var string
     */
    public $code;

    /**
     * @var pax
     */
    public $pax;
    protected $_name = [
        'code' => 'code',
        'pax' => 'pax',
    ];

    public function validate()
    {
        if (null !== $this->pax) {
            $this->pax->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->code) {
            $res['code'] = $this->code;
        }

        if (null !== $this->pax) {
            $res['pax'] = null !== $this->pax ? $this->pax->toArray($noStream) : $this->pax;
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
        if (isset($map['code'])) {
            $model->code = $map['code'];
        }

        if (isset($map['pax'])) {
            $model->pax = pax::fromMap($map['pax']);
        }

        return $model;
    }
}
