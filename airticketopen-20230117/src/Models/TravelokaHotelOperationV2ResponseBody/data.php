<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\errors;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels;

class data extends Model
{
    /**
     * @var errors[]
     */
    public $errors;

    /**
     * @var hotels[]
     */
    public $hotels;
    protected $_name = [
        'errors' => 'errors',
        'hotels' => 'hotels',
    ];

    public function validate()
    {
        if (\is_array($this->errors)) {
            Model::validateArray($this->errors);
        }
        if (\is_array($this->hotels)) {
            Model::validateArray($this->hotels);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->errors) {
            if (\is_array($this->errors)) {
                $res['errors'] = [];
                $n1 = 0;
                foreach ($this->errors as $item1) {
                    $res['errors'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->hotels) {
            if (\is_array($this->hotels)) {
                $res['hotels'] = [];
                $n1 = 0;
                foreach ($this->hotels as $item1) {
                    $res['hotels'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['errors'])) {
            if (!empty($map['errors'])) {
                $model->errors = [];
                $n1 = 0;
                foreach ($map['errors'] as $item1) {
                    $model->errors[$n1] = errors::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['hotels'])) {
            if (!empty($map['hotels'])) {
                $model->hotels = [];
                $n1 = 0;
                foreach ($map['hotels'] as $item1) {
                    $model->hotels[$n1] = hotels::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
