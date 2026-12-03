<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\NAS\V20170626\Models\DescribeSpecificationsResponseBody\specifications\specification\specification;

use AlibabaCloud\Dara\Model;

class relation extends Model
{
    /**
     * @var relation\relation[]
     */
    public $relation;
    protected $_name = [
        'relation' => 'Relation',
    ];

    public function validate()
    {
        if (\is_array($this->relation)) {
            Model::validateArray($this->relation);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->relation) {
            if (\is_array($this->relation)) {
                $res['Relation'] = [];
                $n1 = 0;
                foreach ($this->relation as $item1) {
                    $res['Relation'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['Relation'])) {
            if (!empty($map['Relation'])) {
                $model->relation = [];
                $n1 = 0;
                foreach ($map['Relation'] as $item1) {
                    $model->relation[$n1] = relation\relation::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
