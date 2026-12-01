<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class GetEntityPortraitRequest extends Model
{
    /**
     * @var string
     */
    public $dims;
    protected $_name = [
        'dims' => 'dims',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->dims) {
            $res['dims'] = $this->dims;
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
        if (isset($map['dims'])) {
            $model->dims = $map['dims'];
        }

        return $model;
    }
}
