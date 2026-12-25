<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayModificationClassesResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayModificationClassesResponseBody\targetGatewayClasses\targetGatewayClass;

class targetGatewayClasses extends Model
{
    /**
     * @var targetGatewayClass[]
     */
    public $targetGatewayClass;
    protected $_name = [
        'targetGatewayClass' => 'TargetGatewayClass',
    ];

    public function validate()
    {
        if (\is_array($this->targetGatewayClass)) {
            Model::validateArray($this->targetGatewayClass);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->targetGatewayClass) {
            if (\is_array($this->targetGatewayClass)) {
                $res['TargetGatewayClass'] = [];
                $n1 = 0;
                foreach ($this->targetGatewayClass as $item1) {
                    $res['TargetGatewayClass'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['TargetGatewayClass'])) {
            if (!empty($map['TargetGatewayClass'])) {
                $model->targetGatewayClass = [];
                $n1 = 0;
                foreach ($map['TargetGatewayClass'] as $item1) {
                    $model->targetGatewayClass[$n1] = targetGatewayClass::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
