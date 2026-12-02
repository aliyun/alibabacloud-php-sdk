<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeProtectionEntitiesResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeProtectionEntitiesResponseBody\protectionEntities\protectionEntity;

class protectionEntities extends Model
{
    /**
     * @var protectionEntity[]
     */
    public $protectionEntity;
    protected $_name = [
        'protectionEntity' => 'ProtectionEntity',
    ];

    public function validate()
    {
        if (\is_array($this->protectionEntity)) {
            Model::validateArray($this->protectionEntity);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->protectionEntity) {
            if (\is_array($this->protectionEntity)) {
                $res['ProtectionEntity'] = [];
                $n1 = 0;
                foreach ($this->protectionEntity as $item1) {
                    $res['ProtectionEntity'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['ProtectionEntity'])) {
            if (!empty($map['ProtectionEntity'])) {
                $model->protectionEntity = [];
                $n1 = 0;
                foreach ($map['ProtectionEntity'] as $item1) {
                    $model->protectionEntity[$n1] = protectionEntity::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
