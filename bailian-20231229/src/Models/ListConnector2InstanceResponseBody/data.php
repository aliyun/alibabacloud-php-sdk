<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Bailian\V20231229\Models\ListConnector2InstanceResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Bailian\V20231229\Models\ListConnector2InstanceResponseBody\data\instanceList;

class data extends Model
{
    /**
     * @var bool
     */
    public $hasNext;

    /**
     * @var instanceList[]
     */
    public $instanceList;

    /**
     * @var int
     */
    public $maxResults;

    /**
     * @var string
     */
    public $nextToken;
    protected $_name = [
        'hasNext' => 'hasNext',
        'instanceList' => 'instanceList',
        'maxResults' => 'maxResults',
        'nextToken' => 'nextToken',
    ];

    public function validate()
    {
        if (\is_array($this->instanceList)) {
            Model::validateArray($this->instanceList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->hasNext) {
            $res['hasNext'] = $this->hasNext;
        }

        if (null !== $this->instanceList) {
            if (\is_array($this->instanceList)) {
                $res['instanceList'] = [];
                $n1 = 0;
                foreach ($this->instanceList as $item1) {
                    $res['instanceList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->maxResults) {
            $res['maxResults'] = $this->maxResults;
        }

        if (null !== $this->nextToken) {
            $res['nextToken'] = $this->nextToken;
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
        if (isset($map['hasNext'])) {
            $model->hasNext = $map['hasNext'];
        }

        if (isset($map['instanceList'])) {
            if (!empty($map['instanceList'])) {
                $model->instanceList = [];
                $n1 = 0;
                foreach ($map['instanceList'] as $item1) {
                    $model->instanceList[$n1] = instanceList::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['maxResults'])) {
            $model->maxResults = $map['maxResults'];
        }

        if (isset($map['nextToken'])) {
            $model->nextToken = $map['nextToken'];
        }

        return $model;
    }
}
