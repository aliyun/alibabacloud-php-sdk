<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ververica\V20220718\Models;

use AlibabaCloud\Dara\Model;

class GetAiFunctionResultRequest extends Model
{
    /**
     * @var string
     */
    public $dt;
    protected $_name = [
        'dt' => 'dt',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->dt) {
            $res['dt'] = $this->dt;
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
        if (isset($map['dt'])) {
            $model->dt = $map['dt'];
        }

        return $model;
    }
}
