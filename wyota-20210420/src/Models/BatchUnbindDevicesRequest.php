<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Wyota\V20210420\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Wyota\V20210420\Models\BatchUnbindDevicesRequest\batchUnbindDevicesParams;

class BatchUnbindDevicesRequest extends Model
{
    /**
     * @var batchUnbindDevicesParams[]
     */
    public $batchUnbindDevicesParams;
    protected $_name = [
        'batchUnbindDevicesParams' => 'BatchUnbindDevicesParams',
    ];

    public function validate()
    {
        if (\is_array($this->batchUnbindDevicesParams)) {
            Model::validateArray($this->batchUnbindDevicesParams);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->batchUnbindDevicesParams) {
            if (\is_array($this->batchUnbindDevicesParams)) {
                $res['BatchUnbindDevicesParams'] = [];
                $n1 = 0;
                foreach ($this->batchUnbindDevicesParams as $item1) {
                    $res['BatchUnbindDevicesParams'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['BatchUnbindDevicesParams'])) {
            if (!empty($map['BatchUnbindDevicesParams'])) {
                $model->batchUnbindDevicesParams = [];
                $n1 = 0;
                foreach ($map['BatchUnbindDevicesParams'] as $item1) {
                    $model->batchUnbindDevicesParams[$n1] = batchUnbindDevicesParams::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
