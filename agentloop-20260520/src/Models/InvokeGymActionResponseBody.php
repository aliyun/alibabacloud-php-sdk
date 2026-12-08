<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentLoop\V20260520\Models;

use AlibabaCloud\Dara\Model;

class InvokeGymActionResponseBody extends Model
{
    /**
     * @var string
     */
    public $action;

    /**
     * @var Gym
     */
    public $gym;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string
     */
    public $triggerId;
    protected $_name = [
        'action' => 'action',
        'gym' => 'gym',
        'requestId' => 'requestId',
        'triggerId' => 'triggerId',
    ];

    public function validate()
    {
        if (null !== $this->gym) {
            $this->gym->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->action) {
            $res['action'] = $this->action;
        }

        if (null !== $this->gym) {
            $res['gym'] = null !== $this->gym ? $this->gym->toArray($noStream) : $this->gym;
        }

        if (null !== $this->requestId) {
            $res['requestId'] = $this->requestId;
        }

        if (null !== $this->triggerId) {
            $res['triggerId'] = $this->triggerId;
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
        if (isset($map['action'])) {
            $model->action = $map['action'];
        }

        if (isset($map['gym'])) {
            $model->gym = Gym::fromMap($map['gym']);
        }

        if (isset($map['requestId'])) {
            $model->requestId = $map['requestId'];
        }

        if (isset($map['triggerId'])) {
            $model->triggerId = $map['triggerId'];
        }

        return $model;
    }
}
