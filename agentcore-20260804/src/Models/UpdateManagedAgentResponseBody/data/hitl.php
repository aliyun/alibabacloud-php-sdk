<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models\UpdateManagedAgentResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AgentCore\V20260804\Models\UpdateManagedAgentResponseBody\data\hitl\askUser;

class hitl extends Model
{
    /**
     * @var askUser
     */
    public $askUser;
    protected $_name = [
        'askUser' => 'askUser',
    ];

    public function validate()
    {
        if (null !== $this->askUser) {
            $this->askUser->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->askUser) {
            $res['askUser'] = null !== $this->askUser ? $this->askUser->toArray($noStream) : $this->askUser;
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
        if (isset($map['askUser'])) {
            $model->askUser = askUser::fromMap($map['askUser']);
        }

        return $model;
    }
}
