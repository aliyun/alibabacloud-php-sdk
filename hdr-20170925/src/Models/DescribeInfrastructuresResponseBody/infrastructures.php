<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeInfrastructuresResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeInfrastructuresResponseBody\infrastructures\infrastructure;

class infrastructures extends Model
{
    /**
     * @var infrastructure[]
     */
    public $infrastructure;
    protected $_name = [
        'infrastructure' => 'infrastructure',
    ];

    public function validate()
    {
        if (\is_array($this->infrastructure)) {
            Model::validateArray($this->infrastructure);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->infrastructure) {
            if (\is_array($this->infrastructure)) {
                $res['infrastructure'] = [];
                $n1 = 0;
                foreach ($this->infrastructure as $item1) {
                    $res['infrastructure'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['infrastructure'])) {
            if (!empty($map['infrastructure'])) {
                $model->infrastructure = [];
                $n1 = 0;
                foreach ($map['infrastructure'] as $item1) {
                    $model->infrastructure[$n1] = infrastructure::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
