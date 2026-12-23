<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\UpdateDerivedIndexRequest\command;

class UpdateDerivedIndexRequest extends Model
{
    /**
     * @var command
     */
    public $command;

    /**
     * @var int
     */
    public $derivedIndexId;

    /**
     * @var int
     */
    public $opTenantId;

    /**
     * @var string
     */
    public $opUserId;

    /**
     * @var int
     */
    public $projectId;
    protected $_name = [
        'command' => 'Command',
        'derivedIndexId' => 'DerivedIndexId',
        'opTenantId' => 'OpTenantId',
        'opUserId' => 'OpUserId',
        'projectId' => 'ProjectId',
    ];

    public function validate()
    {
        if (null !== $this->command) {
            $this->command->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->command) {
            $res['Command'] = null !== $this->command ? $this->command->toArray($noStream) : $this->command;
        }

        if (null !== $this->derivedIndexId) {
            $res['DerivedIndexId'] = $this->derivedIndexId;
        }

        if (null !== $this->opTenantId) {
            $res['OpTenantId'] = $this->opTenantId;
        }

        if (null !== $this->opUserId) {
            $res['OpUserId'] = $this->opUserId;
        }

        if (null !== $this->projectId) {
            $res['ProjectId'] = $this->projectId;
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
        if (isset($map['Command'])) {
            $model->command = command::fromMap($map['Command']);
        }

        if (isset($map['DerivedIndexId'])) {
            $model->derivedIndexId = $map['DerivedIndexId'];
        }

        if (isset($map['OpTenantId'])) {
            $model->opTenantId = $map['OpTenantId'];
        }

        if (isset($map['OpUserId'])) {
            $model->opUserId = $map['OpUserId'];
        }

        if (isset($map['ProjectId'])) {
            $model->projectId = $map['ProjectId'];
        }

        return $model;
    }
}
