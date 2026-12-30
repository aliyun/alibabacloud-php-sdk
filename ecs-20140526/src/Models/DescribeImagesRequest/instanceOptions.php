<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ecs\V20140526\Models\DescribeImagesRequest;

use AlibabaCloud\Dara\Model;

class instanceOptions extends Model
{
    /**
     * @var string[]
     */
    public $cpuPlatform;
    protected $_name = [
        'cpuPlatform' => 'CpuPlatform',
    ];

    public function validate()
    {
        if (\is_array($this->cpuPlatform)) {
            Model::validateArray($this->cpuPlatform);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->cpuPlatform) {
            if (\is_array($this->cpuPlatform)) {
                $res['CpuPlatform'] = [];
                $n1 = 0;
                foreach ($this->cpuPlatform as $item1) {
                    $res['CpuPlatform'][$n1] = $item1;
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
        if (isset($map['CpuPlatform'])) {
            if (!empty($map['CpuPlatform'])) {
                $model->cpuPlatform = [];
                $n1 = 0;
                foreach ($map['CpuPlatform'] as $item1) {
                    $model->cpuPlatform[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
