<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListNetworkLinksResponseBody\data\networkLinkInfoList;

use AlibabaCloud\Dara\Model;

class passthroughProperties extends Model
{
    /**
     * @var string
     */
    public $securityGroup;

    /**
     * @var string
     */
    public $vSwitchId;
    protected $_name = [
        'securityGroup' => 'securityGroup',
        'vSwitchId' => 'vSwitchId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->securityGroup) {
            $res['securityGroup'] = $this->securityGroup;
        }

        if (null !== $this->vSwitchId) {
            $res['vSwitchId'] = $this->vSwitchId;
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
        if (isset($map['securityGroup'])) {
            $model->securityGroup = $map['securityGroup'];
        }

        if (isset($map['vSwitchId'])) {
            $model->vSwitchId = $map['vSwitchId'];
        }

        return $model;
    }
}
