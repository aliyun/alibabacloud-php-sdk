<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\UpdateCompositeBizConditionResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var int
     */
    public $bizConditionId;
    protected $_name = [
        'bizConditionId' => 'BizConditionId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->bizConditionId) {
            $res['BizConditionId'] = $this->bizConditionId;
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
        if (isset($map['BizConditionId'])) {
            $model->bizConditionId = $map['BizConditionId'];
        }

        return $model;
    }
}
