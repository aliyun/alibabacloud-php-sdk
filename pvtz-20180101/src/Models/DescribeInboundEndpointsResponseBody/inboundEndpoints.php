<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Pvtz\V20180101\Models\DescribeInboundEndpointsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Pvtz\V20180101\Models\DescribeInboundEndpointsResponseBody\inboundEndpoints\inboundEndpoint;

class inboundEndpoints extends Model
{
    /**
     * @var inboundEndpoint[]
     */
    public $inboundEndpoint;
    protected $_name = [
        'inboundEndpoint' => 'InboundEndpoint',
    ];

    public function validate()
    {
        if (\is_array($this->inboundEndpoint)) {
            Model::validateArray($this->inboundEndpoint);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->inboundEndpoint) {
            if (\is_array($this->inboundEndpoint)) {
                $res['InboundEndpoint'] = [];
                $n1 = 0;
                foreach ($this->inboundEndpoint as $item1) {
                    $res['InboundEndpoint'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['InboundEndpoint'])) {
            if (!empty($map['InboundEndpoint'])) {
                $model->inboundEndpoint = [];
                $n1 = 0;
                foreach ($map['InboundEndpoint'] as $item1) {
                    $model->inboundEndpoint[$n1] = inboundEndpoint::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
