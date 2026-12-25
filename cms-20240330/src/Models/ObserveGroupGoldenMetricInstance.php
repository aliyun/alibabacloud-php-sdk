<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class ObserveGroupGoldenMetricInstance extends Model
{
    /**
     * @var string
     */
    public $identityField;

    /**
     * @var string
     */
    public $key;

    /**
     * @var string
     */
    public $region;

    /**
     * @var float
     */
    public $value;
    protected $_name = [
        'identityField' => 'identityField',
        'key' => 'key',
        'region' => 'region',
        'value' => 'value',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->identityField) {
            $res['identityField'] = $this->identityField;
        }

        if (null !== $this->key) {
            $res['key'] = $this->key;
        }

        if (null !== $this->region) {
            $res['region'] = $this->region;
        }

        if (null !== $this->value) {
            $res['value'] = $this->value;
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
        if (isset($map['identityField'])) {
            $model->identityField = $map['identityField'];
        }

        if (isset($map['key'])) {
            $model->key = $map['key'];
        }

        if (isset($map['region'])) {
            $model->region = $map['region'];
        }

        if (isset($map['value'])) {
            $model->value = $map['value'];
        }

        return $model;
    }
}
