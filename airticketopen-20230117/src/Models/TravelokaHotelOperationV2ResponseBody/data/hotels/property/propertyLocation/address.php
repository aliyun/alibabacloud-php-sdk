<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\property\propertyLocation;

use AlibabaCloud\Dara\Model;

class address extends Model
{
    /**
     * @var string
     */
    public $city;

    /**
     * @var string
     */
    public $country;

    /**
     * @var string[]
     */
    public $line;

    /**
     * @var string
     */
    public $postalCode;

    /**
     * @var string
     */
    public $province;
    protected $_name = [
        'city' => 'city',
        'country' => 'country',
        'line' => 'line',
        'postalCode' => 'postalCode',
        'province' => 'province',
    ];

    public function validate()
    {
        if (\is_array($this->line)) {
            Model::validateArray($this->line);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->city) {
            $res['city'] = $this->city;
        }

        if (null !== $this->country) {
            $res['country'] = $this->country;
        }

        if (null !== $this->line) {
            if (\is_array($this->line)) {
                $res['line'] = [];
                $n1 = 0;
                foreach ($this->line as $item1) {
                    $res['line'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->postalCode) {
            $res['postalCode'] = $this->postalCode;
        }

        if (null !== $this->province) {
            $res['province'] = $this->province;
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
        if (isset($map['city'])) {
            $model->city = $map['city'];
        }

        if (isset($map['country'])) {
            $model->country = $map['country'];
        }

        if (isset($map['line'])) {
            if (!empty($map['line'])) {
                $model->line = [];
                $n1 = 0;
                foreach ($map['line'] as $item1) {
                    $model->line[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['postalCode'])) {
            $model->postalCode = $map['postalCode'];
        }

        if (isset($map['province'])) {
            $model->province = $map['province'];
        }

        return $model;
    }
}
