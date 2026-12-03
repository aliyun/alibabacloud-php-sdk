<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\NAS\V20170626\Models\DescribeSpecificationsResponseBody\specifications\specification;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\NAS\V20170626\Models\DescribeSpecificationsResponseBody\specifications\specification\specification\invisible;
use AlibabaCloud\SDK\NAS\V20170626\Models\DescribeSpecificationsResponseBody\specifications\specification\specification\key;
use AlibabaCloud\SDK\NAS\V20170626\Models\DescribeSpecificationsResponseBody\specifications\specification\specification\override;
use AlibabaCloud\SDK\NAS\V20170626\Models\DescribeSpecificationsResponseBody\specifications\specification\specification\relation;
use AlibabaCloud\SDK\NAS\V20170626\Models\DescribeSpecificationsResponseBody\specifications\specification\specification\value;

class specification extends Model
{
    /**
     * @var invisible
     */
    public $invisible;

    /**
     * @var key
     */
    public $key;

    /**
     * @var string
     */
    public $name;

    /**
     * @var override
     */
    public $override;

    /**
     * @var relation
     */
    public $relation;

    /**
     * @var value
     */
    public $value;
    protected $_name = [
        'invisible' => 'Invisible',
        'key' => 'Key',
        'name' => 'Name',
        'override' => 'Override',
        'relation' => 'Relation',
        'value' => 'Value',
    ];

    public function validate()
    {
        if (null !== $this->invisible) {
            $this->invisible->validate();
        }
        if (null !== $this->key) {
            $this->key->validate();
        }
        if (null !== $this->override) {
            $this->override->validate();
        }
        if (null !== $this->relation) {
            $this->relation->validate();
        }
        if (null !== $this->value) {
            $this->value->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->invisible) {
            $res['Invisible'] = null !== $this->invisible ? $this->invisible->toArray($noStream) : $this->invisible;
        }

        if (null !== $this->key) {
            $res['Key'] = null !== $this->key ? $this->key->toArray($noStream) : $this->key;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->override) {
            $res['Override'] = null !== $this->override ? $this->override->toArray($noStream) : $this->override;
        }

        if (null !== $this->relation) {
            $res['Relation'] = null !== $this->relation ? $this->relation->toArray($noStream) : $this->relation;
        }

        if (null !== $this->value) {
            $res['Value'] = null !== $this->value ? $this->value->toArray($noStream) : $this->value;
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
        if (isset($map['Invisible'])) {
            $model->invisible = invisible::fromMap($map['Invisible']);
        }

        if (isset($map['Key'])) {
            $model->key = key::fromMap($map['Key']);
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['Override'])) {
            $model->override = override::fromMap($map['Override']);
        }

        if (isset($map['Relation'])) {
            $model->relation = relation::fromMap($map['Relation']);
        }

        if (isset($map['Value'])) {
            $model->value = value::fromMap($map['Value']);
        }

        return $model;
    }
}
