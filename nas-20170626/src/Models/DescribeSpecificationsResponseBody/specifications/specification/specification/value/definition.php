<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\NAS\V20170626\Models\DescribeSpecificationsResponseBody\specifications\specification\specification\value;

use AlibabaCloud\Dara\Model;

class definition extends Model
{
    /**
     * @var definition\definition[]
     */
    public $definition;
    protected $_name = [
        'definition' => 'Definition',
    ];

    public function validate()
    {
        if (\is_array($this->definition)) {
            Model::validateArray($this->definition);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->definition) {
            if (\is_array($this->definition)) {
                $res['Definition'] = [];
                $n1 = 0;
                foreach ($this->definition as $item1) {
                    $res['Definition'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['Definition'])) {
            if (!empty($map['Definition'])) {
                $model->definition = [];
                $n1 = 0;
                foreach ($map['Definition'] as $item1) {
                    $model->definition[$n1] = definition\definition::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
