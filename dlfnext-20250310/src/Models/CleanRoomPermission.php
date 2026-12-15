<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\DlfNext\V20250310\Models;

use AlibabaCloud\Dara\Model;

class CleanRoomPermission extends Model
{
    /**
     * @var string
     */
    public $principal;

    /**
     * @var string
     */
    public $privilege;
    protected $_name = [
        'principal' => 'principal',
        'privilege' => 'privilege',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->principal) {
            $res['principal'] = $this->principal;
        }

        if (null !== $this->privilege) {
            $res['privilege'] = $this->privilege;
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
        if (isset($map['principal'])) {
            $model->principal = $map['principal'];
        }

        if (isset($map['privilege'])) {
            $model->privilege = $map['privilege'];
        }

        return $model;
    }
}
