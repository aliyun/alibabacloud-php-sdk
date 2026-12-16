<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\APIG\V20240327\Models\ModelApiApiInfo\publishedExecution\endpoints\entries;

use AlibabaCloud\Dara\Model;

class primaryTargets extends Model
{
    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $slot;

    /**
     * @var int
     */
    public $weight;
    protected $_name = [
        'name' => 'name',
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
        if (null !== $this->name) {
            $res['name'] = $this->name;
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
        if (isset($map['name'])) {
            $model->name = $map['name'];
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
