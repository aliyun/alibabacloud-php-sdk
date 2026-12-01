<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetEntityPortraitGraphResponseBody\edges;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetEntityPortraitGraphResponseBody\nodes;

class GetEntityPortraitGraphResponseBody extends Model
{
    /**
     * @var edges[]
     */
    public $edges;

    /**
     * @var int
     */
    public $limit;

    /**
     * @var nodes[]
     */
    public $nodes;

    /**
     * @var int
     */
    public $total;

    /**
     * @var string
     */
    public $workspace;
    protected $_name = [
        'edges' => 'edges',
        'limit' => 'limit',
        'nodes' => 'nodes',
        'total' => 'total',
        'workspace' => 'workspace',
    ];

    public function validate()
    {
        if (\is_array($this->edges)) {
            Model::validateArray($this->edges);
        }
        if (\is_array($this->nodes)) {
            Model::validateArray($this->nodes);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->edges) {
            if (\is_array($this->edges)) {
                $res['edges'] = [];
                $n1 = 0;
                foreach ($this->edges as $item1) {
                    $res['edges'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->limit) {
            $res['limit'] = $this->limit;
        }

        if (null !== $this->nodes) {
            if (\is_array($this->nodes)) {
                $res['nodes'] = [];
                $n1 = 0;
                foreach ($this->nodes as $item1) {
                    $res['nodes'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->total) {
            $res['total'] = $this->total;
        }

        if (null !== $this->workspace) {
            $res['workspace'] = $this->workspace;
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
        if (isset($map['edges'])) {
            if (!empty($map['edges'])) {
                $model->edges = [];
                $n1 = 0;
                foreach ($map['edges'] as $item1) {
                    $model->edges[$n1] = edges::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['limit'])) {
            $model->limit = $map['limit'];
        }

        if (isset($map['nodes'])) {
            if (!empty($map['nodes'])) {
                $model->nodes = [];
                $n1 = 0;
                foreach ($map['nodes'] as $item1) {
                    $model->nodes[$n1] = nodes::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['total'])) {
            $model->total = $map['total'];
        }

        if (isset($map['workspace'])) {
            $model->workspace = $map['workspace'];
        }

        return $model;
    }
}
