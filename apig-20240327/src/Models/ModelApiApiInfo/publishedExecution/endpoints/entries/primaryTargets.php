<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\APIG\V20240327\Models\ModelApiApiInfo\publishedExecution\endpoints\entries;

use AlibabaCloud\Dara\Model;

class primaryTargets extends Model
{
    /**
     * @var string
     */
    public $convertTo;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $protocolMode;

    /**
     * @var string
     */
    public $slot;

    /**
     * @var int
     */
    public $weight;
    protected $_name = [
        'convertTo' => 'convertTo',
        'name' => 'name',
        'protocolMode' => 'protocolMode',
        'slot' => 'slot',
        'weight' => 'weight',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->convertTo) {
            $res['convertTo'] = $this->convertTo;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->protocolMode) {
            $res['protocolMode'] = $this->protocolMode;
        }

        if (null !== $this->slot) {
            $res['slot'] = $this->slot;
        }

        if (null !== $this->weight) {
            $res['weight'] = $this->weight;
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
        if (isset($map['convertTo'])) {
            $model->convertTo = $map['convertTo'];
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['protocolMode'])) {
            $model->protocolMode = $map['protocolMode'];
        }

        if (isset($map['slot'])) {
            $model->slot = $map['slot'];
        }

        if (isset($map['weight'])) {
            $model->weight = $map['weight'];
        }

        return $model;
    }
}
