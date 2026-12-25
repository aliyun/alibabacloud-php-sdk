<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Csas\V20230120\Models;

use AlibabaCloud\Dara\Model;

class DownloadControlMatchExpression extends Model
{
    /**
     * @var DownloadControlMatchExpressionCondition[]
     */
    public $conditions;

    /**
     * @var string
     */
    public $formula;
    protected $_name = [
        'conditions' => 'Conditions',
        'formula' => 'Formula',
    ];

    public function validate()
    {
        if (\is_array($this->conditions)) {
            Model::validateArray($this->conditions);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->conditions) {
            if (\is_array($this->conditions)) {
                $res['Conditions'] = [];
                $n1 = 0;
                foreach ($this->conditions as $item1) {
                    $res['Conditions'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->formula) {
            $res['Formula'] = $this->formula;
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
        if (isset($map['Conditions'])) {
            if (!empty($map['Conditions'])) {
                $model->conditions = [];
                $n1 = 0;
                foreach ($map['Conditions'] as $item1) {
                    $model->conditions[$n1] = DownloadControlMatchExpressionCondition::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Formula'])) {
            $model->formula = $map['Formula'];
        }

        return $model;
    }
}
