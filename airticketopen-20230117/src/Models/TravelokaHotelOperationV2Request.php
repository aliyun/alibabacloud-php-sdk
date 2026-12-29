<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models;

use AlibabaCloud\Dara\Model;

class TravelokaHotelOperationV2Request extends Model
{
    /**
     * @var string[]
     */
    public $countryISOs;

    /**
     * @var string[]
     */
    public $fields;

    /**
     * @var string
     */
    public $from;

    /**
     * @var string
     */
    public $lastUpdateTime;

    /**
     * @var string
     */
    public $locale;

    /**
     * @var string[]
     */
    public $providerHotelIds;

    /**
     * @var string
     */
    public $to;
    protected $_name = [
        'countryISOs' => 'countryISOs',
        'fields' => 'fields',
        'from' => 'from',
        'lastUpdateTime' => 'lastUpdateTime',
        'locale' => 'locale',
        'providerHotelIds' => 'providerHotelIds',
        'to' => 'to',
    ];

    public function validate()
    {
        if (\is_array($this->countryISOs)) {
            Model::validateArray($this->countryISOs);
        }
        if (\is_array($this->fields)) {
            Model::validateArray($this->fields);
        }
        if (\is_array($this->providerHotelIds)) {
            Model::validateArray($this->providerHotelIds);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->countryISOs) {
            if (\is_array($this->countryISOs)) {
                $res['countryISOs'] = [];
                $n1 = 0;
                foreach ($this->countryISOs as $item1) {
                    $res['countryISOs'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->fields) {
            if (\is_array($this->fields)) {
                $res['fields'] = [];
                $n1 = 0;
                foreach ($this->fields as $item1) {
                    $res['fields'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->from) {
            $res['from'] = $this->from;
        }

        if (null !== $this->lastUpdateTime) {
            $res['lastUpdateTime'] = $this->lastUpdateTime;
        }

        if (null !== $this->locale) {
            $res['locale'] = $this->locale;
        }

        if (null !== $this->providerHotelIds) {
            if (\is_array($this->providerHotelIds)) {
                $res['providerHotelIds'] = [];
                $n1 = 0;
                foreach ($this->providerHotelIds as $item1) {
                    $res['providerHotelIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->to) {
            $res['to'] = $this->to;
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
        if (isset($map['countryISOs'])) {
            if (!empty($map['countryISOs'])) {
                $model->countryISOs = [];
                $n1 = 0;
                foreach ($map['countryISOs'] as $item1) {
                    $model->countryISOs[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['fields'])) {
            if (!empty($map['fields'])) {
                $model->fields = [];
                $n1 = 0;
                foreach ($map['fields'] as $item1) {
                    $model->fields[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['from'])) {
            $model->from = $map['from'];
        }

        if (isset($map['lastUpdateTime'])) {
            $model->lastUpdateTime = $map['lastUpdateTime'];
        }

        if (isset($map['locale'])) {
            $model->locale = $map['locale'];
        }

        if (isset($map['providerHotelIds'])) {
            if (!empty($map['providerHotelIds'])) {
                $model->providerHotelIds = [];
                $n1 = 0;
                foreach ($map['providerHotelIds'] as $item1) {
                    $model->providerHotelIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['to'])) {
            $model->to = $map['to'];
        }

        return $model;
    }
}
