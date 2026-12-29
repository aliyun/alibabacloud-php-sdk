<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ecs\V20140526\Models\DescribeInstancesResponseBody\instances\instance\cpuOptions;

use AlibabaCloud\Dara\Model;

class allowedCpuPlatforms extends Model
{
    /**
     * @var string[]
     */
    public $allowedCpuPlatform;
    protected $_name = [
        'allowedCpuPlatform' => 'AllowedCpuPlatform',
    ];

    public function validate()
    {
        if (\is_array($this->allowedCpuPlatform)) {
            Model::validateArray($this->allowedCpuPlatform);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->allowedCpuPlatform) {
            if (\is_array($this->allowedCpuPlatform)) {
                $res['AllowedCpuPlatform'] = [];
                $n1 = 0;
                foreach ($this->allowedCpuPlatform as $item1) {
                    $res['AllowedCpuPlatform'][$n1] = $item1;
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
        if (isset($map['AllowedCpuPlatform'])) {
            if (!empty($map['AllowedCpuPlatform'])) {
                $model->allowedCpuPlatform = [];
                $n1 = 0;
                foreach ($map['AllowedCpuPlatform'] as $item1) {
                    $model->allowedCpuPlatform[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
