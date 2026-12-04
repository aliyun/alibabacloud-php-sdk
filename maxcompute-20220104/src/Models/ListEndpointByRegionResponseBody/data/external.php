<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListEndpointByRegionResponseBody\data;

use AlibabaCloud\Dara\Model;

class external extends Model
{
    /**
     * @var string
     */
    public $mcEndpoint;

    /**
     * @var string
     */
    public $tunnelEndpoint;
    protected $_name = [
        'mcEndpoint' => 'mcEndpoint',
        'tunnelEndpoint' => 'tunnelEndpoint',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->mcEndpoint) {
            $res['mcEndpoint'] = $this->mcEndpoint;
        }

        if (null !== $this->tunnelEndpoint) {
            $res['tunnelEndpoint'] = $this->tunnelEndpoint;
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
        if (isset($map['mcEndpoint'])) {
            $model->mcEndpoint = $map['mcEndpoint'];
        }

        if (isset($map['tunnelEndpoint'])) {
            $model->tunnelEndpoint = $map['tunnelEndpoint'];
        }

        return $model;
    }
}
