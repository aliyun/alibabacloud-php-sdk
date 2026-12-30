<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Adb\V20211201\Models\GetLineageEdgesResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Adb\V20211201\Models\GetLineageEdgesResponseBody\data\downstream;
use AlibabaCloud\SDK\Adb\V20211201\Models\GetLineageEdgesResponseBody\data\upstream;

class data extends Model
{
    /**
     * @var downstream[]
     */
    public $downstream;

    /**
     * @var string
     */
    public $objectName;

    /**
     * @var string
     */
    public $objectType;

    /**
     * @var upstream[]
     */
    public $upstream;
    protected $_name = [
        'downstream' => 'Downstream',
        'objectName' => 'ObjectName',
        'objectType' => 'ObjectType',
        'upstream' => 'Upstream',
    ];

    public function validate()
    {
        if (\is_array($this->downstream)) {
            Model::validateArray($this->downstream);
        }
        if (\is_array($this->upstream)) {
            Model::validateArray($this->upstream);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->downstream) {
            if (\is_array($this->downstream)) {
                $res['Downstream'] = [];
                $n1 = 0;
                foreach ($this->downstream as $item1) {
                    $res['Downstream'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->objectName) {
            $res['ObjectName'] = $this->objectName;
        }

        if (null !== $this->objectType) {
            $res['ObjectType'] = $this->objectType;
        }

        if (null !== $this->upstream) {
            if (\is_array($this->upstream)) {
                $res['Upstream'] = [];
                $n1 = 0;
                foreach ($this->upstream as $item1) {
                    $res['Upstream'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['Downstream'])) {
            if (!empty($map['Downstream'])) {
                $model->downstream = [];
                $n1 = 0;
                foreach ($map['Downstream'] as $item1) {
                    $model->downstream[$n1] = downstream::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['ObjectName'])) {
            $model->objectName = $map['ObjectName'];
        }

        if (isset($map['ObjectType'])) {
            $model->objectType = $map['ObjectType'];
        }

        if (isset($map['Upstream'])) {
            if (!empty($map['Upstream'])) {
                $model->upstream = [];
                $n1 = 0;
                foreach ($map['Upstream'] as $item1) {
                    $model->upstream[$n1] = upstream::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
