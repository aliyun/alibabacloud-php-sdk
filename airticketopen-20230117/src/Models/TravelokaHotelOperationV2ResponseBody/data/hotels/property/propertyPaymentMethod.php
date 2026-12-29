<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\property;

use AlibabaCloud\Dara\Model;

class propertyPaymentMethod extends Model
{
    /**
     * @var string[]
     */
    public $rateTypes;
    protected $_name = [
        'rateTypes' => 'rateTypes',
    ];

    public function validate()
    {
        if (\is_array($this->rateTypes)) {
            Model::validateArray($this->rateTypes);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->rateTypes) {
            if (\is_array($this->rateTypes)) {
                $res['rateTypes'] = [];
                $n1 = 0;
                foreach ($this->rateTypes as $item1) {
                    $res['rateTypes'][$n1] = $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['rateTypes'])) {
            if (!empty($map['rateTypes'])) {
                $model->rateTypes = [];
                $n1 = 0;
                foreach ($map['rateTypes'] as $item1) {
                    $model->rateTypes[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
