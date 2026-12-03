<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\NAS\V20170626\Models\DescribeSpecificationsResponseBody\specifications\specification\specification\invisible\invisible\condition;

use AlibabaCloud\Dara\Model;

class condition extends Model
{
    /**
     * @var string
     */
    public $conditionName;

    /**
     * @var string
     */
    public $conditionOption;
    protected $_name = [
        'conditionName' => 'ConditionName',
        'conditionOption' => 'ConditionOption',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->conditionName) {
            $res['ConditionName'] = $this->conditionName;
        }

        if (null !== $this->conditionOption) {
            $res['ConditionOption'] = $this->conditionOption;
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
        if (isset($map['ConditionName'])) {
            $model->conditionName = $map['ConditionName'];
        }

        if (isset($map['ConditionOption'])) {
            $model->conditionOption = $map['ConditionOption'];
        }

        return $model;
    }
}
