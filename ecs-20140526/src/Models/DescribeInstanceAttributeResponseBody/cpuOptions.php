<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ecs\V20140526\Models\DescribeInstanceAttributeResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Ecs\V20140526\Models\DescribeInstanceAttributeResponseBody\cpuOptions\allowedCpuPlatforms;

class cpuOptions extends Model
{
    /**
     * @var allowedCpuPlatforms
     */
    public $allowedCpuPlatforms;

    /**
     * @var string
     */
    public $cpuPlatform;
    protected $_name = [
        'allowedCpuPlatforms' => 'AllowedCpuPlatforms',
        'cpuPlatform' => 'CpuPlatform',
    ];

    public function validate()
    {
        if (null !== $this->allowedCpuPlatforms) {
            $this->allowedCpuPlatforms->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->allowedCpuPlatforms) {
            $res['AllowedCpuPlatforms'] = null !== $this->allowedCpuPlatforms ? $this->allowedCpuPlatforms->toArray($noStream) : $this->allowedCpuPlatforms;
        }

        if (null !== $this->cpuPlatform) {
            $res['CpuPlatform'] = $this->cpuPlatform;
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
        if (isset($map['AllowedCpuPlatforms'])) {
            $model->allowedCpuPlatforms = allowedCpuPlatforms::fromMap($map['AllowedCpuPlatforms']);
        }

        if (isset($map['CpuPlatform'])) {
            $model->cpuPlatform = $map['CpuPlatform'];
        }

        return $model;
    }
}
