<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Aiad\V20261022\Models;

use AlibabaCloud\Dara\Model;

class BatchGetMediaInfosShrinkRequest extends Model
{
    /**
     * @var string
     */
    public $mediaIdsShrink;
    protected $_name = [
        'mediaIdsShrink' => 'MediaIds',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->mediaIdsShrink) {
            $res['MediaIds'] = $this->mediaIdsShrink;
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
        if (isset($map['MediaIds'])) {
            $model->mediaIdsShrink = $map['MediaIds'];
        }

        return $model;
    }
}
