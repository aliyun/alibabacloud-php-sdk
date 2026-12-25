<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayBlockVolumesResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayBlockVolumesResponseBody\blockVolumes\blockVolume;

class blockVolumes extends Model
{
    /**
     * @var blockVolume[]
     */
    public $blockVolume;
    protected $_name = [
        'blockVolume' => 'BlockVolume',
    ];

    public function validate()
    {
        if (\is_array($this->blockVolume)) {
            Model::validateArray($this->blockVolume);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->blockVolume) {
            if (\is_array($this->blockVolume)) {
                $res['BlockVolume'] = [];
                $n1 = 0;
                foreach ($this->blockVolume as $item1) {
                    $res['BlockVolume'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['BlockVolume'])) {
            if (!empty($map['BlockVolume'])) {
                $model->blockVolume = [];
                $n1 = 0;
                foreach ($map['BlockVolume'] as $item1) {
                    $model->blockVolume[$n1] = blockVolume::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
