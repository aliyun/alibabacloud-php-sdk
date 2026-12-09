<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\EhpcInstant\V20230701\Models;

use AlibabaCloud\Dara\Model;

class DeleteVpcConnectionRequest extends Model
{
    /**
     * @var string
     */
    public $vpcConnectionId;
    protected $_name = [
        'vpcConnectionId' => 'VpcConnectionId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->vpcConnectionId) {
            $res['VpcConnectionId'] = $this->vpcConnectionId;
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
        if (isset($map['VpcConnectionId'])) {
            $model->vpcConnectionId = $map['VpcConnectionId'];
        }

        return $model;
    }
}
