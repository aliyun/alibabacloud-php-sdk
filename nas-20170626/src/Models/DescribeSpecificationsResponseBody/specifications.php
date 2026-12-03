<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\NAS\V20170626\Models\DescribeSpecificationsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\NAS\V20170626\Models\DescribeSpecificationsResponseBody\specifications\specification;

class specifications extends Model
{
    /**
     * @var specification
     */
    public $specification;
    protected $_name = [
        'specification' => 'Specification',
    ];

    public function validate()
    {
        if (null !== $this->specification) {
            $this->specification->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->specification) {
            $res['Specification'] = null !== $this->specification ? $this->specification->toArray($noStream) : $this->specification;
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
        if (isset($map['Specification'])) {
            $model->specification = specification::fromMap($map['Specification']);
        }

        return $model;
    }
}
