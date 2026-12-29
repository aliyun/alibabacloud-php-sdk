<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models;

use AlibabaCloud\Dara\Model;

class TravelokaHotelOperationV2ShrinkRequest extends Model
{
    /**
     * @var string
     */
    public $countryISOsShrink;

    /**
     * @var string
     */
    public $fieldsShrink;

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
     * @var string
     */
    public $providerHotelIdsShrink;

    /**
     * @var string
     */
    public $to;
    protected $_name = [
        'countryISOsShrink' => 'countryISOs',
        'fieldsShrink' => 'fields',
        'from' => 'from',
        'lastUpdateTime' => 'lastUpdateTime',
        'locale' => 'locale',
        'providerHotelIdsShrink' => 'providerHotelIds',
        'to' => 'to',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->countryISOsShrink) {
            $res['countryISOs'] = $this->countryISOsShrink;
        }

        if (null !== $this->fieldsShrink) {
            $res['fields'] = $this->fieldsShrink;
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

        if (null !== $this->providerHotelIdsShrink) {
            $res['providerHotelIds'] = $this->providerHotelIdsShrink;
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
            $model->countryISOsShrink = $map['countryISOs'];
        }

        if (isset($map['fields'])) {
            $model->fieldsShrink = $map['fields'];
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
            $model->providerHotelIdsShrink = $map['providerHotelIds'];
        }

        if (isset($map['to'])) {
            $model->to = $map['to'];
        }

        return $model;
    }
}
