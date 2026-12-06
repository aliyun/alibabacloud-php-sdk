<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\RemoveAppLoginMethodResponseBody;

use AlibabaCloud\Dara\Model;

class module extends Model
{
    /**
     * @var string
     */
    public $loginMethodId;

    /**
     * @var bool
     */
    public $removed;
    protected $_name = [
        'loginMethodId' => 'LoginMethodId',
        'removed' => 'Removed',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->loginMethodId) {
            $res['LoginMethodId'] = $this->loginMethodId;
        }

        if (null !== $this->removed) {
            $res['Removed'] = $this->removed;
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
        if (isset($map['LoginMethodId'])) {
            $model->loginMethodId = $map['LoginMethodId'];
        }

        if (isset($map['Removed'])) {
            $model->removed = $map['Removed'];
        }

        return $model;
    }
}
