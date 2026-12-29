<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\DataResultsValue\inventories;

use AlibabaCloud\Dara\Model;

class providerOriginalRate extends Model
{
    /**
     * @var string
     */
    public $currency;

    /**
     * @var float
     */
    public $totalFare;

    /**
     * @var float
     */
    public $taxes;

    /**
     * @var float
     */
    public $fees;
    protected $_name = [
        'currency' => 'currency',
        'totalFare' => 'totalFare',
        'taxes' => 'taxes',
        'fees' => 'fees',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->currency) {
            $res['currency'] = $this->currency;
        }

        if (null !== $this->totalFare) {
            $res['totalFare'] = $this->totalFare;
        }

        if (null !== $this->taxes) {
            $res['taxes'] = $this->taxes;
        }

        if (null !== $this->fees) {
            $res['fees'] = $this->fees;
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
        if (isset($map['currency'])) {
            $model->currency = $map['currency'];
        }

        if (isset($map['totalFare'])) {
            $model->totalFare = $map['totalFare'];
        }

        if (isset($map['taxes'])) {
            $model->taxes = $map['taxes'];
        }

        if (isset($map['fees'])) {
            $model->fees = $map['fees'];
        }

        return $model;
    }
}
