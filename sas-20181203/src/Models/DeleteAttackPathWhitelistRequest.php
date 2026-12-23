<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models;

use AlibabaCloud\Dara\Model;

class DeleteAttackPathWhitelistRequest extends Model
{
    /**
     * @var string
     */
    public $attackPathWhitelistId;

    /**
     * @var int
     */
    public $resourceDirectoryAccountId;
    protected $_name = [
        'attackPathWhitelistId' => 'AttackPathWhitelistId',
        'resourceDirectoryAccountId' => 'ResourceDirectoryAccountId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->attackPathWhitelistId) {
            $res['AttackPathWhitelistId'] = $this->attackPathWhitelistId;
        }

        if (null !== $this->resourceDirectoryAccountId) {
            $res['ResourceDirectoryAccountId'] = $this->resourceDirectoryAccountId;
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
        if (isset($map['AttackPathWhitelistId'])) {
            $model->attackPathWhitelistId = $map['AttackPathWhitelistId'];
        }

        if (isset($map['ResourceDirectoryAccountId'])) {
            $model->resourceDirectoryAccountId = $map['ResourceDirectoryAccountId'];
        }

        return $model;
    }
}
