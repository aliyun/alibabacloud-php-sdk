<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models;

use AlibabaCloud\Dara\Model;

class ListMyFocusResourceShrinkRequest extends Model
{
    /**
     * @var string
     */
    public $resTypesShrink;
    protected $_name = [
        'resTypesShrink' => 'resTypes',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->resTypesShrink) {
            $res['resTypes'] = $this->resTypesShrink;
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
        if (isset($map['resTypes'])) {
            $model->resTypesShrink = $map['resTypes'];
        }

        return $model;
    }
}
