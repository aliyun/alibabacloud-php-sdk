<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class ExportAlertRulesShrinkRequest extends Model
{
    /**
     * @var string
     */
    public $alertRuleIdsShrink;

    /**
     * @var string
     */
    public $format;
    protected $_name = [
        'alertRuleIdsShrink' => 'alertRuleIds',
        'format' => 'format',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->alertRuleIdsShrink) {
            $res['alertRuleIds'] = $this->alertRuleIdsShrink;
        }

        if (null !== $this->format) {
            $res['format'] = $this->format;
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
        if (isset($map['alertRuleIds'])) {
            $model->alertRuleIdsShrink = $map['alertRuleIds'];
        }

        if (isset($map['format'])) {
            $model->format = $map['format'];
        }

        return $model;
    }
}
