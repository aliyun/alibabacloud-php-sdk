<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Green\V20220302\Models\MultiModalGuardAsyncResultResponseBody\data\redactResult;

use AlibabaCloud\Dara\Model;

class video extends Model
{
    /**
     * @var int
     */
    public $fps;
    protected $_name = [
        'fps' => 'Fps',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->fps) {
            $res['Fps'] = $this->fps;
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
        if (isset($map['Fps'])) {
            $model->fps = $map['Fps'];
        }

        return $model;
    }
}
