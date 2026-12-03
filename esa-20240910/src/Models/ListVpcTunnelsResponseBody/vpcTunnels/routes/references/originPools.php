<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ESA\V20240910\Models\ListVpcTunnelsResponseBody\vpcTunnels\routes\references;

use AlibabaCloud\Dara\Model;

class originPools extends Model
{
    /**
     * @var int
     */
    public $originPoolId;

    /**
     * @var string
     */
    public $originPoolName;
    protected $_name = [
        'originPoolId' => 'OriginPoolId',
        'originPoolName' => 'OriginPoolName',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->originPoolId) {
            $res['OriginPoolId'] = $this->originPoolId;
        }

        if (null !== $this->originPoolName) {
            $res['OriginPoolName'] = $this->originPoolName;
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
        if (isset($map['OriginPoolId'])) {
            $model->originPoolId = $map['OriginPoolId'];
        }

        if (isset($map['OriginPoolName'])) {
            $model->originPoolName = $map['OriginPoolName'];
        }

        return $model;
    }
}
