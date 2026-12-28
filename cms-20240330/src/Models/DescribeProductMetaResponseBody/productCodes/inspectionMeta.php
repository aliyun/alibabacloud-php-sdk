<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\DescribeProductMetaResponseBody\productCodes;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cms\V20240330\Models\DescribeProductMetaResponseBody\productCodes\inspectionMeta\namespaces;

class inspectionMeta extends Model
{
    /**
     * @var namespaces[]
     */
    public $namespaces;
    protected $_name = [
        'namespaces' => 'namespaces',
    ];

    public function validate()
    {
        if (\is_array($this->namespaces)) {
            Model::validateArray($this->namespaces);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->namespaces) {
            if (\is_array($this->namespaces)) {
                $res['namespaces'] = [];
                $n1 = 0;
                foreach ($this->namespaces as $item1) {
                    $res['namespaces'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['namespaces'])) {
            if (!empty($map['namespaces'])) {
                $model->namespaces = [];
                $n1 = 0;
                foreach ($map['namespaces'] as $item1) {
                    $model->namespaces[$n1] = namespaces::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
