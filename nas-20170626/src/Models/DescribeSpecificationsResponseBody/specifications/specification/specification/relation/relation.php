<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\NAS\V20170626\Models\DescribeSpecificationsResponseBody\specifications\specification\specification\relation;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\NAS\V20170626\Models\DescribeSpecificationsResponseBody\specifications\specification\specification\relation\relation\relationShip;

class relation extends Model
{
    /**
     * @var string
     */
    public $relationName;

    /**
     * @var relationShip
     */
    public $relationShip;
    protected $_name = [
        'relationName' => 'RelationName',
        'relationShip' => 'RelationShip',
    ];

    public function validate()
    {
        if (null !== $this->relationShip) {
            $this->relationShip->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->relationName) {
            $res['RelationName'] = $this->relationName;
        }

        if (null !== $this->relationShip) {
            $res['RelationShip'] = null !== $this->relationShip ? $this->relationShip->toArray($noStream) : $this->relationShip;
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
        if (isset($map['RelationName'])) {
            $model->relationName = $map['RelationName'];
        }

        if (isset($map['RelationShip'])) {
            $model->relationShip = relationShip::fromMap($map['RelationShip']);
        }

        return $model;
    }
}
