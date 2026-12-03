<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\NAS\V20170626\Models\DescribeSpecificationsResponseBody\specifications\specification\specification\override\override;

use AlibabaCloud\Dara\Model;

class option extends Model
{
    /**
     * @var string[]
     */
    public $option;
    protected $_name = [
        'option' => 'Option',
    ];

    public function validate()
    {
        if (\is_array($this->option)) {
            Model::validateArray($this->option);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->option) {
            if (\is_array($this->option)) {
                $res['Option'] = [];
                $n1 = 0;
                foreach ($this->option as $item1) {
                    $res['Option'][$n1] = $item1;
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
        if (isset($map['Option'])) {
            if (!empty($map['Option'])) {
                $model->option = [];
                $n1 = 0;
                foreach ($map['Option'] as $item1) {
                    $model->option[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
