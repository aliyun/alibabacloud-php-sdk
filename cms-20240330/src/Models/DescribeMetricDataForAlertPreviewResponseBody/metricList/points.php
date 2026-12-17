<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\DescribeMetricDataForAlertPreviewResponseBody\metricList;

use AlibabaCloud\Dara\Model;

class points extends Model
{
    /**
     * @var string
     */
    public $t;

    /**
     * @var string
     */
    public $v;
    protected $_name = [
        't' => 't',
        'v' => 'v',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->t) {
            $res['t'] = $this->t;
        }

        if (null !== $this->v) {
            $res['v'] = $this->v;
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
        if (isset($map['t'])) {
            $model->t = $map['t'];
        }

        if (isset($map['v'])) {
            $model->v = $map['v'];
        }

        return $model;
    }
}
