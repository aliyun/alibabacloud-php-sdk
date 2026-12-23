<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\IaCService\V20210806\Models;

use AlibabaCloud\Dara\Model;

class TriggerStackRequest extends Model
{
    /**
     * @var string
     */
    public $clientToken;

    /**
     * @var string
     */
    public $codeVersionId;

    /**
     * @var string
     */
    public $command;

    /**
     * @var string
     */
    public $sourceTriggerId;
    protected $_name = [
        'clientToken' => 'clientToken',
        'codeVersionId' => 'codeVersionId',
        'command' => 'command',
        'sourceTriggerId' => 'sourceTriggerId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->clientToken) {
            $res['clientToken'] = $this->clientToken;
        }

        if (null !== $this->codeVersionId) {
            $res['codeVersionId'] = $this->codeVersionId;
        }

        if (null !== $this->command) {
            $res['command'] = $this->command;
        }

        if (null !== $this->sourceTriggerId) {
            $res['sourceTriggerId'] = $this->sourceTriggerId;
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
        if (isset($map['clientToken'])) {
            $model->clientToken = $map['clientToken'];
        }

        if (isset($map['codeVersionId'])) {
            $model->codeVersionId = $map['codeVersionId'];
        }

        if (isset($map['command'])) {
            $model->command = $map['command'];
        }

        if (isset($map['sourceTriggerId'])) {
            $model->sourceTriggerId = $map['sourceTriggerId'];
        }

        return $model;
    }
}
