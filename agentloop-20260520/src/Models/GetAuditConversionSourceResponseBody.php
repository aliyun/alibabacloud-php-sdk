<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentLoop\V20260520\Models;

use AlibabaCloud\Dara\Model;

class GetAuditConversionSourceResponseBody extends Model
{
    /**
     * @var string
     */
    public $id;

    /**
     * @var bool
     */
    public $selected;
    protected $_name = [
        'id' => 'id',
        'selected' => 'selected',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->id) {
            $res['id'] = $this->id;
        }

        if (null !== $this->selected) {
            $res['selected'] = $this->selected;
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
        if (isset($map['id'])) {
            $model->id = $map['id'];
        }

        if (isset($map['selected'])) {
            $model->selected = $map['selected'];
        }

        return $model;
    }
}
