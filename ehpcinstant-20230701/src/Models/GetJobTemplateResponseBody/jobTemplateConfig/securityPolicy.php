<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\EhpcInstant\V20230701\Models\GetJobTemplateResponseBody\jobTemplateConfig;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\GetJobTemplateResponseBody\jobTemplateConfig\securityPolicy\fireWallPolicy;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\GetJobTemplateResponseBody\jobTemplateConfig\securityPolicy\securityGroup;

class securityPolicy extends Model
{
    /**
     * @var fireWallPolicy
     */
    public $fireWallPolicy;

    /**
     * @var securityGroup
     */
    public $securityGroup;
    protected $_name = [
        'fireWallPolicy' => 'FireWallPolicy',
        'securityGroup' => 'SecurityGroup',
    ];

    public function validate()
    {
        if (null !== $this->fireWallPolicy) {
            $this->fireWallPolicy->validate();
        }
        if (null !== $this->securityGroup) {
            $this->securityGroup->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->fireWallPolicy) {
            $res['FireWallPolicy'] = null !== $this->fireWallPolicy ? $this->fireWallPolicy->toArray($noStream) : $this->fireWallPolicy;
        }

        if (null !== $this->securityGroup) {
            $res['SecurityGroup'] = null !== $this->securityGroup ? $this->securityGroup->toArray($noStream) : $this->securityGroup;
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
        if (isset($map['FireWallPolicy'])) {
            $model->fireWallPolicy = fireWallPolicy::fromMap($map['FireWallPolicy']);
        }

        if (isset($map['SecurityGroup'])) {
            $model->securityGroup = securityGroup::fromMap($map['SecurityGroup']);
        }

        return $model;
    }
}
