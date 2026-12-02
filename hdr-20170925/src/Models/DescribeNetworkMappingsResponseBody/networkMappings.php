<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeNetworkMappingsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeNetworkMappingsResponseBody\networkMappings\networkMapping;

class networkMappings extends Model
{
    /**
     * @var networkMapping[]
     */
    public $networkMapping;
    protected $_name = [
        'networkMapping' => 'NetworkMapping',
    ];

    public function validate()
    {
        if (\is_array($this->networkMapping)) {
            Model::validateArray($this->networkMapping);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->networkMapping) {
            if (\is_array($this->networkMapping)) {
                $res['NetworkMapping'] = [];
                $n1 = 0;
                foreach ($this->networkMapping as $item1) {
                    $res['NetworkMapping'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['NetworkMapping'])) {
            if (!empty($map['NetworkMapping'])) {
                $model->networkMapping = [];
                $n1 = 0;
                foreach ($map['NetworkMapping'] as $item1) {
                    $model->networkMapping[$n1] = networkMapping::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
