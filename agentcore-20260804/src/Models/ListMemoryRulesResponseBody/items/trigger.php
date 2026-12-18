<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models\ListMemoryRulesResponseBody\items;

use AlibabaCloud\Dara\Model;

class trigger extends Model
{
    /**
     * @var int
     */
    public $intervalSeconds;

    /**
     * @var int
     */
    public $messageCount;

    /**
     * @var int
     */
    public $tokenCount;
    protected $_name = [
        'intervalSeconds' => 'intervalSeconds',
        'messageCount' => 'messageCount',
        'tokenCount' => 'tokenCount',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->intervalSeconds) {
            $res['intervalSeconds'] = $this->intervalSeconds;
        }

        if (null !== $this->messageCount) {
            $res['messageCount'] = $this->messageCount;
        }

        if (null !== $this->tokenCount) {
            $res['tokenCount'] = $this->tokenCount;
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
        if (isset($map['intervalSeconds'])) {
            $model->intervalSeconds = $map['intervalSeconds'];
        }

        if (isset($map['messageCount'])) {
            $model->messageCount = $map['messageCount'];
        }

        if (isset($map['tokenCount'])) {
            $model->tokenCount = $map['tokenCount'];
        }

        return $model;
    }
}
