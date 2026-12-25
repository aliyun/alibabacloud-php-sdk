<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeStorageBundlesResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeStorageBundlesResponseBody\storageBundles\storageBundle;

class storageBundles extends Model
{
    /**
     * @var storageBundle[]
     */
    public $storageBundle;
    protected $_name = [
        'storageBundle' => 'StorageBundle',
    ];

    public function validate()
    {
        if (\is_array($this->storageBundle)) {
            Model::validateArray($this->storageBundle);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->storageBundle) {
            if (\is_array($this->storageBundle)) {
                $res['StorageBundle'] = [];
                $n1 = 0;
                foreach ($this->storageBundle as $item1) {
                    $res['StorageBundle'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['StorageBundle'])) {
            if (!empty($map['StorageBundle'])) {
                $model->storageBundle = [];
                $n1 = 0;
                foreach ($map['StorageBundle'] as $item1) {
                    $model->storageBundle[$n1] = storageBundle::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
