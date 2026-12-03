<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ESA\V20240910\Models;

use AlibabaCloud\Dara\Model;

class CreateVpcTunnelResponseBody extends Model
{
    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string
     */
    public $status;

    /**
     * @var int[]
     */
    public $tunnelRouteIds;

    /**
     * @var int
     */
    public $vpcTunnelId;
    protected $_name = [
        'requestId' => 'RequestId',
        'status' => 'Status',
        'tunnelRouteIds' => 'TunnelRouteIds',
        'vpcTunnelId' => 'VpcTunnelId',
    ];

    public function validate()
    {
        if (\is_array($this->tunnelRouteIds)) {
            Model::validateArray($this->tunnelRouteIds);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->tunnelRouteIds) {
            if (\is_array($this->tunnelRouteIds)) {
                $res['TunnelRouteIds'] = [];
                $n1 = 0;
                foreach ($this->tunnelRouteIds as $item1) {
                    $res['TunnelRouteIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->vpcTunnelId) {
            $res['VpcTunnelId'] = $this->vpcTunnelId;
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
        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['TunnelRouteIds'])) {
            if (!empty($map['TunnelRouteIds'])) {
                $model->tunnelRouteIds = [];
                $n1 = 0;
                foreach ($map['TunnelRouteIds'] as $item1) {
                    $model->tunnelRouteIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['VpcTunnelId'])) {
            $model->vpcTunnelId = $map['VpcTunnelId'];
        }

        return $model;
    }
}
