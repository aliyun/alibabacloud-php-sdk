<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\ListTagKeysResponseBody;

use AlibabaCloud\Dara\Model;

class keys extends Model
{
    /**
     * @var string
     */
    public $category;

    /**
     * @var string
     */
    public $key;
    protected $_name = [
        'category' => 'category',
        'key' => 'key',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->category) {
            $res['category'] = $this->category;
        }

        if (null !== $this->key) {
            $res['key'] = $this->key;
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
        if (isset($map['category'])) {
            $model->category = $map['category'];
        }

        if (isset($map['key'])) {
            $model->key = $map['key'];
        }

        return $model;
    }
}
