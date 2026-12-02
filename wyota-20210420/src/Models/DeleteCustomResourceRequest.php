<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Wyota\V20210420\Models;

use AlibabaCloud\Dara\Model;

class DeleteCustomResourceRequest extends Model
{
    /**
     * @var string
     */
    public $customResourceId;

    /**
     * @var string
     */
    public $mainBizType;
    protected $_name = [
        'customResourceId' => 'CustomResourceId',
        'mainBizType' => 'MainBizType',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->customResourceId) {
            $res['CustomResourceId'] = $this->customResourceId;
        }

        if (null !== $this->mainBizType) {
            $res['MainBizType'] = $this->mainBizType;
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
        if (isset($map['CustomResourceId'])) {
            $model->customResourceId = $map['CustomResourceId'];
        }

        if (isset($map['MainBizType'])) {
            $model->mainBizType = $map['MainBizType'];
        }

        return $model;
    }
}
