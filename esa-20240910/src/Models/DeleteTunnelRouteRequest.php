<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ESA\V20240910\Models;

use AlibabaCloud\Dara\Model;

class DeleteTunnelRouteRequest extends Model
{
    /**
     * @var int
     */
    public $tunnelRouteId;
    protected $_name = [
        'tunnelRouteId' => 'TunnelRouteId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->tunnelRouteId) {
            $res['TunnelRouteId'] = $this->tunnelRouteId;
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
        if (isset($map['TunnelRouteId'])) {
            $model->tunnelRouteId = $map['TunnelRouteId'];
        }

        return $model;
    }
}
