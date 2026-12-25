<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeTasksResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeTasksResponseBody\tasks\simpleTask;

class tasks extends Model
{
    /**
     * @var simpleTask[]
     */
    public $simpleTask;
    protected $_name = [
        'simpleTask' => 'SimpleTask',
    ];

    public function validate()
    {
        if (\is_array($this->simpleTask)) {
            Model::validateArray($this->simpleTask);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->simpleTask) {
            if (\is_array($this->simpleTask)) {
                $res['SimpleTask'] = [];
                $n1 = 0;
                foreach ($this->simpleTask as $item1) {
                    $res['SimpleTask'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['SimpleTask'])) {
            if (!empty($map['SimpleTask'])) {
                $model->simpleTask = [];
                $n1 = 0;
                foreach ($map['SimpleTask'] as $item1) {
                    $model->simpleTask[$n1] = simpleTask::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
