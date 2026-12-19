<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\QwenB2BChat\V20261218\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\QwenB2BChat\V20261218\Models\ChatRequest\messages;
use AlibabaCloud\SDK\QwenB2BChat\V20261218\Models\ChatRequest\userInfo;

class ChatRequest extends Model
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
     * @var mixed
     */
    public $debug;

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
    public $enableTextImageMixed;

    /**
     * @var int
     */
    public $maxTokens;

    /**
     * @var bool
     */
    public $outputAudio;

    /**
     * @var bool
     */
    public $responseStreaming;

    /**
     * @var float
     */
    public $temperature;

    /**
     * @var float
     */
    public $topP;
    protected $_name = [
        'appId' => 'appId',
        'appScene' => 'appScene',
        'historyOwner' => 'historyOwner',
        'requestId' => 'requestId',
        'sessionId' => 'sessionId',
        'userInfo' => 'userInfo',
        'messages' => 'messages',
        'debug' => 'debug',
        'deepthink' => 'deepthink',
        'directAgent' => 'directAgent',
        'enableTextImageMixed' => 'enableTextImageMixed',
        'maxTokens' => 'maxTokens',
        'outputAudio' => 'outputAudio',
        'responseStreaming' => 'responseStreaming',
        'temperature' => 'temperature',
        'topP' => 'topP',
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

        if (null !== $this->debug) {
            $res['debug'] = $this->debug;
        }

        if (null !== $this->deepthink) {
            $res['deepthink'] = $this->deepthink;
        }

        if (null !== $this->directAgent) {
            $res['directAgent'] = $this->directAgent;
        }

        if (null !== $this->enableTextImageMixed) {
            $res['enableTextImageMixed'] = $this->enableTextImageMixed;
        }

        if (null !== $this->maxTokens) {
            $res['maxTokens'] = $this->maxTokens;
        }

        if (null !== $this->outputAudio) {
            $res['outputAudio'] = $this->outputAudio;
        }

        if (null !== $this->responseStreaming) {
            $res['responseStreaming'] = $this->responseStreaming;
        }

        if (null !== $this->temperature) {
            $res['temperature'] = $this->temperature;
        }

        if (null !== $this->topP) {
            $res['topP'] = $this->topP;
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

        if (isset($map['debug'])) {
            $model->debug = $map['debug'];
        }

        if (isset($map['deepthink'])) {
            $model->deepthink = $map['deepthink'];
        }

        if (isset($map['directAgent'])) {
            $model->directAgent = $map['directAgent'];
        }

        if (isset($map['enableTextImageMixed'])) {
            $model->enableTextImageMixed = $map['enableTextImageMixed'];
        }

        if (isset($map['maxTokens'])) {
            $model->maxTokens = $map['maxTokens'];
        }

        if (isset($map['outputAudio'])) {
            $model->outputAudio = $map['outputAudio'];
        }

        if (isset($map['responseStreaming'])) {
            $model->responseStreaming = $map['responseStreaming'];
        }

        if (isset($map['temperature'])) {
            $model->temperature = $map['temperature'];
        }

        if (isset($map['topP'])) {
            $model->topP = $map['topP'];
        }

        return $model;
    }
}
