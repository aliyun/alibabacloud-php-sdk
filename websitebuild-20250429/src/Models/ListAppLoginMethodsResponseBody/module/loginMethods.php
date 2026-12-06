<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAppLoginMethodsResponseBody\module;

use AlibabaCloud\Dara\Model;

class loginMethods extends Model
{
    /**
     * @var string
     */
    public $createdAt;

    /**
     * @var string
     */
    public $loginMethodId;

    /**
     * @var string
     */
    public $maskedIdentifier;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'createdAt' => 'CreatedAt',
        'loginMethodId' => 'LoginMethodId',
        'maskedIdentifier' => 'MaskedIdentifier',
        'type' => 'Type',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->createdAt) {
            $res['CreatedAt'] = $this->createdAt;
        }

        if (null !== $this->loginMethodId) {
            $res['LoginMethodId'] = $this->loginMethodId;
        }

        if (null !== $this->maskedIdentifier) {
            $res['MaskedIdentifier'] = $this->maskedIdentifier;
        }

        if (null !== $this->type) {
            $res['Type'] = $this->type;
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
        if (isset($map['CreatedAt'])) {
            $model->createdAt = $map['CreatedAt'];
        }

        if (isset($map['LoginMethodId'])) {
            $model->loginMethodId = $map['LoginMethodId'];
        }

        if (isset($map['MaskedIdentifier'])) {
            $model->maskedIdentifier = $map['MaskedIdentifier'];
        }

        if (isset($map['Type'])) {
            $model->type = $map['Type'];
        }

        return $model;
    }
}
