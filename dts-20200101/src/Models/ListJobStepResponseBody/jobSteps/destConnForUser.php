<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dts\V20200101\Models\ListJobStepResponseBody\jobSteps;

use AlibabaCloud\Dara\Model;

class destConnForUser extends Model
{
    /**
     * @var string
     */
    public $eniIp;
    protected $_name = [
        'eniIp' => 'EniIp',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->eniIp) {
            $res['EniIp'] = $this->eniIp;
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
        if (isset($map['EniIp'])) {
            $model->eniIp = $map['EniIp'];
        }

        return $model;
    }
}
