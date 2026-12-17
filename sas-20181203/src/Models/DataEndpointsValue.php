<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models;

use AlibabaCloud\Dara\Model;

class DataEndpointsValue extends Model
{
    /**
     * @var string
     */
    public $shareEndpoint;

    /**
     * @var string
     */
    public $vpcEndpoint;
    protected $_name = [
        'shareEndpoint' => 'ShareEndpoint',
        'vpcEndpoint' => 'VpcEndpoint',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->shareEndpoint) {
            $res['ShareEndpoint'] = $this->shareEndpoint;
        }

        if (null !== $this->vpcEndpoint) {
            $res['VpcEndpoint'] = $this->vpcEndpoint;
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
        if (isset($map['ShareEndpoint'])) {
            $model->shareEndpoint = $map['ShareEndpoint'];
        }

        if (isset($map['VpcEndpoint'])) {
            $model->vpcEndpoint = $map['VpcEndpoint'];
        }

        return $model;
    }
}
