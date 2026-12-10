<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class RenderAlertMetricShrinkRequest extends Model
{
    /**
     * @var string
     */
    public $filterValuesShrink;

    /**
     * @var string
     */
    public $paramValuesShrink;
    protected $_name = [
        'filterValuesShrink' => 'filterValues',
        'paramValuesShrink' => 'paramValues',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->filterValuesShrink) {
            $res['filterValues'] = $this->filterValuesShrink;
        }

        if (null !== $this->paramValuesShrink) {
            $res['paramValues'] = $this->paramValuesShrink;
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
        if (isset($map['filterValues'])) {
            $model->filterValuesShrink = $map['filterValues'];
        }

        if (isset($map['paramValues'])) {
            $model->paramValuesShrink = $map['paramValues'];
        }

        return $model;
    }
}
