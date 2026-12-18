<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\QwenB2BMed\V20261218\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\QwenB2BMed\V20261218\Models\MedicalAgentChatRequest\messages;
use AlibabaCloud\SDK\QwenB2BMed\V20261218\Models\MedicalAgentChatRequest\userInfo;

class MedicalAgentChatRequest extends Model
{
    /**
     * @var string
     */
    public $appId;

    /**
     * @var string
     */
    public $appScene;

    /**
     * @var string
     */
    public $historyOwner;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string
     */
    public $sessionId;

    /**
     * @var userInfo
     */
    public $userInfo;

    /**
     * @var messages[]
     */
    public $messages;

    /**
     * @var string
     */
    public $deepthink;

    /**
     * @var string
     */
    public $directAgent;

    /**
     * @var bool
     */
    public $outputAudio;

    /**
     * @var bool
     */
    public $responseStreaming;
    protected $_name = [
        'appId' => 'appId',
        'appScene' => 'appScene',
        'historyOwner' => 'historyOwner',
        'requestId' => 'requestId',
        'sessionId' => 'sessionId',
        'userInfo' => 'userInfo',
        'messages' => 'messages',
        'deepthink' => 'deepthink',
        'directAgent' => 'directAgent',
        'outputAudio' => 'outputAudio',
        'responseStreaming' => 'responseStreaming',
    ];

    public function validate()
    {
        if (null !== $this->userInfo) {
            $this->userInfo->validate();
        }
        if (\is_array($this->messages)) {
            Model::validateArray($this->messages);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->appId) {
            $res['appId'] = $this->appId;
        }

        if (null !== $this->appScene) {
            $res['appScene'] = $this->appScene;
        }

        if (null !== $this->historyOwner) {
            $res['historyOwner'] = $this->historyOwner;
        }

        if (null !== $this->requestId) {
            $res['requestId'] = $this->requestId;
        }

        if (null !== $this->sessionId) {
            $res['sessionId'] = $this->sessionId;
        }

        if (null !== $this->userInfo) {
            $res['userInfo'] = null !== $this->userInfo ? $this->userInfo->toArray($noStream) : $this->userInfo;
        }

        if (null !== $this->messages) {
            if (\is_array($this->messages)) {
                $res['messages'] = [];
                $n1 = 0;
                foreach ($this->messages as $item1) {
                    $res['messages'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->deepthink) {
            $res['deepthink'] = $this->deepthink;
        }

        if (null !== $this->directAgent) {
            $res['directAgent'] = $this->directAgent;
        }

        if (null !== $this->outputAudio) {
            $res['outputAudio'] = $this->outputAudio;
        }

        if (null !== $this->responseStreaming) {
            $res['responseStreaming'] = $this->responseStreaming;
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
        if (isset($map['appId'])) {
            $model->appId = $map['appId'];
        }

        if (isset($map['appScene'])) {
            $model->appScene = $map['appScene'];
        }

        if (isset($map['historyOwner'])) {
            $model->historyOwner = $map['historyOwner'];
        }

        if (isset($map['requestId'])) {
            $model->requestId = $map['requestId'];
        }

        if (isset($map['sessionId'])) {
            $model->sessionId = $map['sessionId'];
        }

        if (isset($map['userInfo'])) {
            $model->userInfo = userInfo::fromMap($map['userInfo']);
        }

        if (isset($map['messages'])) {
            if (!empty($map['messages'])) {
                $model->messages = [];
                $n1 = 0;
                foreach ($map['messages'] as $item1) {
                    $model->messages[$n1] = messages::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['deepthink'])) {
            $model->deepthink = $map['deepthink'];
        }

        if (isset($map['directAgent'])) {
            $model->directAgent = $map['directAgent'];
        }

        if (isset($map['outputAudio'])) {
            $model->outputAudio = $map['outputAudio'];
        }

        if (isset($map['responseStreaming'])) {
            $model->responseStreaming = $map['responseStreaming'];
        }

        return $model;
    }
}
