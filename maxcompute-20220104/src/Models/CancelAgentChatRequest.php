<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models;

use AlibabaCloud\Dara\Model;

class CancelAgentChatRequest extends Model
{
    /**
     * @var string
     */
    public $agentType;

    /**
     * @var string
     */
    public $conversationId;

    /**
     * @var string
     */
    public $expectedTurnId;
    protected $_name = [
        'agentType' => 'agentType',
        'conversationId' => 'conversationId',
        'expectedTurnId' => 'expectedTurnId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->agentType) {
            $res['agentType'] = $this->agentType;
        }

        if (null !== $this->conversationId) {
            $res['conversationId'] = $this->conversationId;
        }

        if (null !== $this->expectedTurnId) {
            $res['expectedTurnId'] = $this->expectedTurnId;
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
        if (isset($map['agentType'])) {
            $model->agentType = $map['agentType'];
        }

        if (isset($map['conversationId'])) {
            $model->conversationId = $map['conversationId'];
        }

        if (isset($map['expectedTurnId'])) {
            $model->expectedTurnId = $map['expectedTurnId'];
        }

        return $model;
    }
}
