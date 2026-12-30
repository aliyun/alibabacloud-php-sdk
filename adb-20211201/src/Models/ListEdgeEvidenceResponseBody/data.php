<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Adb\V20211201\Models\ListEdgeEvidenceResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Adb\V20211201\Models\ListEdgeEvidenceResponseBody\data\items;

class data extends Model
{
    /**
     * @var items[]
     */
    public $items;

    /**
     * @var string
     */
    public $nextProcessId;

    /**
     * @var string
     */
    public $sourceObjectName;

    /**
     * @var string
     */
    public $targetObjectName;
    protected $_name = [
        'items' => 'Items',
        'nextProcessId' => 'NextProcessId',
        'sourceObjectName' => 'SourceObjectName',
        'targetObjectName' => 'TargetObjectName',
    ];

    public function validate()
    {
        if (\is_array($this->items)) {
            Model::validateArray($this->items);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->items) {
            if (\is_array($this->items)) {
                $res['Items'] = [];
                $n1 = 0;
                foreach ($this->items as $item1) {
                    $res['Items'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->nextProcessId) {
            $res['NextProcessId'] = $this->nextProcessId;
        }

        if (null !== $this->sourceObjectName) {
            $res['SourceObjectName'] = $this->sourceObjectName;
        }

        if (null !== $this->targetObjectName) {
            $res['TargetObjectName'] = $this->targetObjectName;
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
        if (isset($map['Items'])) {
            if (!empty($map['Items'])) {
                $model->items = [];
                $n1 = 0;
                foreach ($map['Items'] as $item1) {
                    $model->items[$n1] = items::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['NextProcessId'])) {
            $model->nextProcessId = $map['NextProcessId'];
        }

        if (isset($map['SourceObjectName'])) {
            $model->sourceObjectName = $map['SourceObjectName'];
        }

        if (isset($map['TargetObjectName'])) {
            $model->targetObjectName = $map['TargetObjectName'];
        }

        return $model;
    }
}
