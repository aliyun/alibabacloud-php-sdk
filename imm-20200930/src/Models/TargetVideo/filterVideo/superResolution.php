<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Imm\V20200930\Models\TargetVideo\filterVideo;

use AlibabaCloud\Dara\Model;

class superResolution extends Model
{
    /**
     * @var string
     */
    public $strength;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'strength' => 'Strength',
        'type' => 'Type',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->strength) {
            $res['Strength'] = $this->strength;
        }

        if (null !== $this->type) {
            $res['Type'] = $this->type;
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
        if (isset($map['Strength'])) {
            $model->strength = $map['Strength'];
        }

        if (isset($map['Type'])) {
            $model->type = $map['Type'];
        }

        return $model;
    }
}
