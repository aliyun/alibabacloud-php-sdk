<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Paidlc\V20201203\Models\GetJobResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetJobResponseBody\profileSpec\modules;

class profileSpec extends Model
{
    /**
     * @var modules[]
     */
    public $modules;

    /**
     * @var int
     */
    public $windowSeconds;
    protected $_name = [
        'modules' => 'Modules',
        'windowSeconds' => 'WindowSeconds',
    ];

    public function validate()
    {
        if (\is_array($this->modules)) {
            Model::validateArray($this->modules);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->modules) {
            if (\is_array($this->modules)) {
                $res['Modules'] = [];
                $n1 = 0;
                foreach ($this->modules as $item1) {
                    $res['Modules'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->windowSeconds) {
            $res['WindowSeconds'] = $this->windowSeconds;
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
        if (isset($map['Modules'])) {
            if (!empty($map['Modules'])) {
                $model->modules = [];
                $n1 = 0;
                foreach ($map['Modules'] as $item1) {
                    $model->modules[$n1] = modules::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['WindowSeconds'])) {
            $model->windowSeconds = $map['WindowSeconds'];
        }

        return $model;
    }
}
