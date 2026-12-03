<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\NAS\V20170626\Models\DescribeSpecificationsResponseBody\specifications\specification\specification\relation\relation;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\NAS\V20170626\Models\DescribeSpecificationsResponseBody\specifications\specification\specification\relation\relation\relationShip\relationShip;

class relationShip extends Model
{
    /**
     * @var relationShip[]
     */
    public $relationShip;
    protected $_name = [
        'relationShip' => 'RelationShip',
    ];

    public function validate()
    {
        if (\is_array($this->relationShip)) {
            Model::validateArray($this->relationShip);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->relationShip) {
            if (\is_array($this->relationShip)) {
                $res['RelationShip'] = [];
                $n1 = 0;
                foreach ($this->relationShip as $item1) {
                    $res['RelationShip'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['RelationShip'])) {
            if (!empty($map['RelationShip'])) {
                $model->relationShip = [];
                $n1 = 0;
                foreach ($map['RelationShip'] as $item1) {
                    $model->relationShip[$n1] = self::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
