<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\DescribeSecurityGroupForIntranetSyntheticResponseBody;

use AlibabaCloud\Dara\Model;

class securityGroups extends Model
{
    /**
     * @var string
     */
    public $securityGroupId;

    /**
     * @var string
     */
    public $securityGroupName;
    protected $_name = [
        'securityGroupId' => 'securityGroupId',
        'securityGroupName' => 'securityGroupName',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->securityGroupId) {
            $res['securityGroupId'] = $this->securityGroupId;
        }

        if (null !== $this->securityGroupName) {
            $res['securityGroupName'] = $this->securityGroupName;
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
        if (isset($map['securityGroupId'])) {
            $model->securityGroupId = $map['securityGroupId'];
        }

        if (isset($map['securityGroupName'])) {
            $model->securityGroupName = $map['securityGroupName'];
        }

        return $model;
    }
}
