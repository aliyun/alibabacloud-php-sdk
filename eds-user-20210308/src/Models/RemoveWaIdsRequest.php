<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Edsuser\V20210308\Models;

use AlibabaCloud\Dara\Model;

class RemoveWaIdsRequest extends Model
{
    /**
     * @var string
     */
    public $businessChannel;

    /**
     * @var string
     */
    public $platform;

    /**
     * @var int[]
     */
    public $waIds;
    protected $_name = [
        'businessChannel' => 'BusinessChannel',
        'platform' => 'Platform',
        'waIds' => 'WaIds',
    ];

    public function validate()
    {
        if (\is_array($this->waIds)) {
            Model::validateArray($this->waIds);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->businessChannel) {
            $res['BusinessChannel'] = $this->businessChannel;
        }

        if (null !== $this->platform) {
            $res['Platform'] = $this->platform;
        }

        if (null !== $this->waIds) {
            if (\is_array($this->waIds)) {
                $res['WaIds'] = [];
                $n1 = 0;
                foreach ($this->waIds as $item1) {
                    $res['WaIds'][$n1] = $item1;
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
        if (isset($map['BusinessChannel'])) {
            $model->businessChannel = $map['BusinessChannel'];
        }

        if (isset($map['Platform'])) {
            $model->platform = $map['Platform'];
        }

        if (isset($map['WaIds'])) {
            if (!empty($map['WaIds'])) {
                $model->waIds = [];
                $n1 = 0;
                foreach ($map['WaIds'] as $item1) {
                    $model->waIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
