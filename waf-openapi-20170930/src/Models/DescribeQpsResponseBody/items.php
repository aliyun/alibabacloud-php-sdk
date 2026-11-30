<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Wafopenapi\V20170930\Models\DescribeQpsResponseBody;

use AlibabaCloud\Dara\Model;

class items extends Model
{
    /**
     * @var string[]
     */
    public $qps;
    protected $_name = [
        'qps' => 'Qps',
    ];

    public function validate()
    {
        if (\is_array($this->qps)) {
            Model::validateArray($this->qps);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->qps) {
            if (\is_array($this->qps)) {
                $res['Qps'] = [];
                $n1 = 0;
                foreach ($this->qps as $item1) {
                    $res['Qps'][$n1] = $item1;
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
        if (isset($map['Qps'])) {
            if (!empty($map['Qps'])) {
                $model->qps = [];
                $n1 = 0;
                foreach ($map['Qps'] as $item1) {
                    $model->qps[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
