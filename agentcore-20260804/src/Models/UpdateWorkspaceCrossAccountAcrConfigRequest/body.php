<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models\UpdateWorkspaceCrossAccountAcrConfigRequest;

use AlibabaCloud\Dara\Model;

class body extends Model
{
    /**
     * @var string
     */
    public $impactToken;

    /**
     * @var string
     */
    public $pullRoleArn;
    protected $_name = [
        'impactToken' => 'impactToken',
        'pullRoleArn' => 'pullRoleArn',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->impactToken) {
            $res['impactToken'] = $this->impactToken;
        }

        if (null !== $this->pullRoleArn) {
            $res['pullRoleArn'] = $this->pullRoleArn;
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
        if (isset($map['impactToken'])) {
            $model->impactToken = $map['impactToken'];
        }

        if (isset($map['pullRoleArn'])) {
            $model->pullRoleArn = $map['pullRoleArn'];
        }

        return $model;
    }
}
