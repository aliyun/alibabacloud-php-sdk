<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sls\V20201230\Models;

use AlibabaCloud\Dara\Model;

class CreateCnameTokenRequest extends Model
{
    /**
     * @var string
     */
    public $cname;
    protected $_name = [
        'cname' => 'cname',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->cname) {
            $res['cname'] = $this->cname;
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
        if (isset($map['cname'])) {
            $model->cname = $map['cname'];
        }

        return $model;
    }
}
