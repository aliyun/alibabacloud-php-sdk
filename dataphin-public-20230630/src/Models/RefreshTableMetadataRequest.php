<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\RefreshTableMetadataRequest\refreshCommand;

class RefreshTableMetadataRequest extends Model
{
    /**
     * @var int
     */
    public $opTenantId;

    /**
     * @var string
     */
    public $opUserId;

    /**
     * @var refreshCommand
     */
    public $refreshCommand;
    protected $_name = [
        'opTenantId' => 'OpTenantId',
        'opUserId' => 'OpUserId',
        'refreshCommand' => 'RefreshCommand',
    ];

    public function validate()
    {
        if (null !== $this->refreshCommand) {
            $this->refreshCommand->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->opTenantId) {
            $res['OpTenantId'] = $this->opTenantId;
        }

        if (null !== $this->opUserId) {
            $res['OpUserId'] = $this->opUserId;
        }

        if (null !== $this->refreshCommand) {
            $res['RefreshCommand'] = null !== $this->refreshCommand ? $this->refreshCommand->toArray($noStream) : $this->refreshCommand;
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
        if (isset($map['OpTenantId'])) {
            $model->opTenantId = $map['OpTenantId'];
        }

        if (isset($map['OpUserId'])) {
            $model->opUserId = $map['OpUserId'];
        }

        if (isset($map['RefreshCommand'])) {
            $model->refreshCommand = refreshCommand::fromMap($map['RefreshCommand']);
        }

        return $model;
    }
}
