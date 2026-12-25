<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dmsenterprise\V20181101\Models\SetForecastAgentInstanceResponseBody;

use AlibabaCloud\Dara\Model;

class root extends Model
{
    /**
     * @var string
     */
    public $forecastAgentIdentity;

    /**
     * @var string
     */
    public $instanceUuid;
    protected $_name = [
        'forecastAgentIdentity' => 'ForecastAgentIdentity',
        'instanceUuid' => 'InstanceUuid',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->forecastAgentIdentity) {
            $res['ForecastAgentIdentity'] = $this->forecastAgentIdentity;
        }

        if (null !== $this->instanceUuid) {
            $res['InstanceUuid'] = $this->instanceUuid;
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
        if (isset($map['ForecastAgentIdentity'])) {
            $model->forecastAgentIdentity = $map['ForecastAgentIdentity'];
        }

        if (isset($map['InstanceUuid'])) {
            $model->instanceUuid = $map['InstanceUuid'];
        }

        return $model;
    }
}
