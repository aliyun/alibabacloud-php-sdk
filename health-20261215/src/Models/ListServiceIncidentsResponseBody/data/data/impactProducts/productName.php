<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Health\V20261215\Models\ListServiceIncidentsResponseBody\data\data\impactProducts;

use AlibabaCloud\Dara\Model;

class productName extends Model
{
    /**
     * @var string
     */
    public $en;

    /**
     * @var string
     */
    public $zh;
    protected $_name = [
        'en' => 'En',
        'zh' => 'Zh',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->en) {
            $res['En'] = $this->en;
        }

        if (null !== $this->zh) {
            $res['Zh'] = $this->zh;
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
        if (isset($map['En'])) {
            $model->en = $map['En'];
        }

        if (isset($map['Zh'])) {
            $model->zh = $map['Zh'];
        }

        return $model;
    }
}
