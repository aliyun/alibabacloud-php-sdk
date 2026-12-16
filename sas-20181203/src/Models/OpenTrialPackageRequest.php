<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models;

use AlibabaCloud\Dara\Model;

class OpenTrialPackageRequest extends Model
{
    /**
     * @var int
     */
    public $autoCloseSwitch;
    protected $_name = [
        'autoCloseSwitch' => 'AutoCloseSwitch',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->autoCloseSwitch) {
            $res['AutoCloseSwitch'] = $this->autoCloseSwitch;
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
        if (isset($map['AutoCloseSwitch'])) {
            $model->autoCloseSwitch = $map['AutoCloseSwitch'];
        }

        return $model;
    }
}
