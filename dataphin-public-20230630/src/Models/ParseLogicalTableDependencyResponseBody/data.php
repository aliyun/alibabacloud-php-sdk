<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\ParseLogicalTableDependencyResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\ParseLogicalTableDependencyResponseBody\data\rootNode;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\ParseLogicalTableDependencyResponseBody\data\upstreamNodes;

class data extends Model
{
    /**
     * @var rootNode
     */
    public $rootNode;

    /**
     * @var upstreamNodes[]
     */
    public $upstreamNodes;
    protected $_name = [
        'rootNode' => 'RootNode',
        'upstreamNodes' => 'UpstreamNodes',
    ];

    public function validate()
    {
        if (null !== $this->rootNode) {
            $this->rootNode->validate();
        }
        if (\is_array($this->upstreamNodes)) {
            Model::validateArray($this->upstreamNodes);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->rootNode) {
            $res['RootNode'] = null !== $this->rootNode ? $this->rootNode->toArray($noStream) : $this->rootNode;
        }

        if (null !== $this->upstreamNodes) {
            if (\is_array($this->upstreamNodes)) {
                $res['UpstreamNodes'] = [];
                $n1 = 0;
                foreach ($this->upstreamNodes as $item1) {
                    $res['UpstreamNodes'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['RootNode'])) {
            $model->rootNode = rootNode::fromMap($map['RootNode']);
        }

        if (isset($map['UpstreamNodes'])) {
            if (!empty($map['UpstreamNodes'])) {
                $model->upstreamNodes = [];
                $n1 = 0;
                foreach ($map['UpstreamNodes'] as $item1) {
                    $model->upstreamNodes[$n1] = upstreamNodes::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
