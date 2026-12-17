<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models\ListFileDetectCustomRuleResponseBody\data;

use AlibabaCloud\Dara\Model;

class ruleContent extends Model
{
    /**
     * @var string
     */
    public $itemType;

    /**
     * @var string
     */
    public $itemValue;

    /**
     * @var string
     */
    public $operator;
    protected $_name = [
        'itemType' => 'ItemType',
        'itemValue' => 'ItemValue',
        'operator' => 'Operator',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->itemType) {
            $res['ItemType'] = $this->itemType;
        }

        if (null !== $this->itemValue) {
            $res['ItemValue'] = $this->itemValue;
        }

        if (null !== $this->operator) {
            $res['Operator'] = $this->operator;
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
        if (isset($map['ItemType'])) {
            $model->itemType = $map['ItemType'];
        }

        if (isset($map['ItemValue'])) {
            $model->itemValue = $map['ItemValue'];
        }

        if (isset($map['Operator'])) {
            $model->operator = $map['Operator'];
        }

        return $model;
    }
}
