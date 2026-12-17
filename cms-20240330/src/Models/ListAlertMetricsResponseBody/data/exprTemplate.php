<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\ListAlertMetricsResponseBody\data;

use AlibabaCloud\Dara\Model;

class exprTemplate extends Model
{
    /**
     * @var string
     */
    public $tpl;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'tpl' => 'tpl',
        'type' => 'type',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->tpl) {
            $res['tpl'] = $this->tpl;
        }

        if (null !== $this->type) {
            $res['type'] = $this->type;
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
        if (isset($map['tpl'])) {
            $model->tpl = $map['tpl'];
        }

        if (isset($map['type'])) {
            $model->type = $map['type'];
        }

        return $model;
    }
}
