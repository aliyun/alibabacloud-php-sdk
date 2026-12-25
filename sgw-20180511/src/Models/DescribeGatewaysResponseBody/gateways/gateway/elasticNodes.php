<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewaysResponseBody\gateways\gateway;

use AlibabaCloud\Dara\Model;

class elasticNodes extends Model
{
    /**
     * @var string[]
     */
    public $elasticNode;
    protected $_name = [
        'elasticNode' => 'ElasticNode',
    ];

    public function validate()
    {
        if (\is_array($this->elasticNode)) {
            Model::validateArray($this->elasticNode);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->elasticNode) {
            if (\is_array($this->elasticNode)) {
                $res['ElasticNode'] = [];
                $n1 = 0;
                foreach ($this->elasticNode as $item1) {
                    $res['ElasticNode'][$n1] = $item1;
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
        if (isset($map['ElasticNode'])) {
            if (!empty($map['ElasticNode'])) {
                $model->elasticNode = [];
                $n1 = 0;
                foreach ($map['ElasticNode'] as $item1) {
                    $model->elasticNode[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
