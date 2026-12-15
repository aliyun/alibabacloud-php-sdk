<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sls\V20201230\Models;

use AlibabaCloud\Dara\Model;

class GetJobInstanceRequest extends Model
{
    /**
     * @var string
     */
    public $callerOwner;
    protected $_name = [
        'callerOwner' => 'callerOwner',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->callerOwner) {
            $res['callerOwner'] = $this->callerOwner;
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
        if (isset($map['callerOwner'])) {
            $model->callerOwner = $map['callerOwner'];
        }

        return $model;
    }
}
