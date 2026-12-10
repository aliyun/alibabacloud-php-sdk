<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Nis\V20211216\Models\SendNapalStreamMessageResponseBody\taskArtifactUpdate\artifact\parts;

use AlibabaCloud\Dara\Model;

class metadata extends Model
{
    /**
     * @var bool
     */
    public $thought;
    protected $_name = [
        'thought' => 'Thought',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->thought) {
            $res['Thought'] = $this->thought;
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
        if (isset($map['Thought'])) {
            $model->thought = $map['Thought'];
        }

        return $model;
    }
}
