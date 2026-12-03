<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\NAS\V20170626\Models\DescribeSpecificationsResponseBody\specifications\specification\specification;

use AlibabaCloud\Dara\Model;

class invisible extends Model
{
    /**
     * @var invisible\invisible[]
     */
    public $invisible;
    protected $_name = [
        'invisible' => 'Invisible',
    ];

    public function validate()
    {
        if (\is_array($this->invisible)) {
            Model::validateArray($this->invisible);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->invisible) {
            if (\is_array($this->invisible)) {
                $res['Invisible'] = [];
                $n1 = 0;
                foreach ($this->invisible as $item1) {
                    $res['Invisible'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['Invisible'])) {
            if (!empty($map['Invisible'])) {
                $model->invisible = [];
                $n1 = 0;
                foreach ($map['Invisible'] as $item1) {
                    $model->invisible[$n1] = invisible\invisible::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
