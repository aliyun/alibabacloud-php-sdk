<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\NAS\V20170626\Models\DescribeSpecificationsResponseBody\specifications\specification\specification;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\NAS\V20170626\Models\DescribeSpecificationsResponseBody\specifications\specification\specification\value\definition;
use AlibabaCloud\SDK\NAS\V20170626\Models\DescribeSpecificationsResponseBody\specifications\specification\specification\value\option;

class value extends Model
{
    /**
     * @var definition
     */
    public $definition;

    /**
     * @var string
     */
    public $name;

    /**
     * @var option
     */
    public $option;
    protected $_name = [
        'definition' => 'Definition',
        'name' => 'Name',
        'option' => 'Option',
    ];

    public function validate()
    {
        if (null !== $this->definition) {
            $this->definition->validate();
        }
        if (null !== $this->option) {
            $this->option->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->definition) {
            $res['Definition'] = null !== $this->definition ? $this->definition->toArray($noStream) : $this->definition;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->option) {
            $res['Option'] = null !== $this->option ? $this->option->toArray($noStream) : $this->option;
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
            $model->definition = definition::fromMap($map['Definition']);
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['Option'])) {
            $model->option = option::fromMap($map['Option']);
        }

        return $model;
    }
}
