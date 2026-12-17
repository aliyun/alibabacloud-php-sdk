<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Pvtz\V20180101\Models\DescribeInboundEndpointsResponseBody\inboundEndpoints\inboundEndpoint;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Pvtz\V20180101\Models\DescribeInboundEndpointsResponseBody\inboundEndpoints\inboundEndpoint\ipConfigs\ipConfig;

class ipConfigs extends Model
{
    /**
     * @var ipConfig[]
     */
    public $ipConfig;
    protected $_name = [
        'ipConfig' => 'IpConfig',
    ];

    public function validate()
    {
        if (\is_array($this->ipConfig)) {
            Model::validateArray($this->ipConfig);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->ipConfig) {
            if (\is_array($this->ipConfig)) {
                $res['IpConfig'] = [];
                $n1 = 0;
                foreach ($this->ipConfig as $item1) {
                    $res['IpConfig'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['IpConfig'])) {
            if (!empty($map['IpConfig'])) {
                $model->ipConfig = [];
                $n1 = 0;
                foreach ($map['IpConfig'] as $item1) {
                    $model->ipConfig[$n1] = ipConfig::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
