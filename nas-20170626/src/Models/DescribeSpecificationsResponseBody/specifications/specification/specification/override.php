<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\NAS\V20170626\Models\DescribeSpecificationsResponseBody\specifications\specification\specification;

use AlibabaCloud\Dara\Model;

class override extends Model
{
    /**
     * @var override\override[]
     */
    public $override;
    protected $_name = [
        'override' => 'Override',
    ];

    public function validate()
    {
        if (\is_array($this->override)) {
            Model::validateArray($this->override);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->override) {
            if (\is_array($this->override)) {
                $res['Override'] = [];
                $n1 = 0;
                foreach ($this->override as $item1) {
                    $res['Override'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['Override'])) {
            if (!empty($map['Override'])) {
                $model->override = [];
                $n1 = 0;
                foreach ($map['Override'] as $item1) {
                    $model->override[$n1] = override\override::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
