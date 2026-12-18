<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models\CreateIdentityProviderRequest\body;

use AlibabaCloud\Dara\Model;

class metadata extends Model
{
    /**
     * @var string
     */
    public $agentId;

    /**
     * @var string
     */
    public $appId;

    /**
     * @var string
     */
    public $appKey;

    /**
     * @var string
     */
    public $appSecret;

    /**
     * @var string
     */
    public $callbackToken;

    /**
     * @var string
     */
    public $contactSyncSecret;

    /**
     * @var string
     */
    public $corpId;

    /**
     * @var string
     */
    public $encodingAesKey;

    /**
     * @var string
     */
    public $encryptKey;

    /**
     * @var string
     */
    public $proxyUrl;

    /**
     * @var string
     */
    public $verificationToken;
    protected $_name = [
        'agentId' => 'agentId',
        'appId' => 'appId',
        'appKey' => 'appKey',
        'appSecret' => 'appSecret',
        'callbackToken' => 'callbackToken',
        'contactSyncSecret' => 'contactSyncSecret',
        'corpId' => 'corpId',
        'encodingAesKey' => 'encodingAesKey',
        'encryptKey' => 'encryptKey',
        'proxyUrl' => 'proxyUrl',
        'verificationToken' => 'verificationToken',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->agentId) {
            $res['agentId'] = $this->agentId;
        }

        if (null !== $this->appId) {
            $res['appId'] = $this->appId;
        }

        if (null !== $this->appKey) {
            $res['appKey'] = $this->appKey;
        }

        if (null !== $this->appSecret) {
            $res['appSecret'] = $this->appSecret;
        }

        if (null !== $this->callbackToken) {
            $res['callbackToken'] = $this->callbackToken;
        }

        if (null !== $this->contactSyncSecret) {
            $res['contactSyncSecret'] = $this->contactSyncSecret;
        }

        if (null !== $this->corpId) {
            $res['corpId'] = $this->corpId;
        }

        if (null !== $this->encodingAesKey) {
            $res['encodingAesKey'] = $this->encodingAesKey;
        }

        if (null !== $this->encryptKey) {
            $res['encryptKey'] = $this->encryptKey;
        }

        if (null !== $this->proxyUrl) {
            $res['proxyUrl'] = $this->proxyUrl;
        }

        if (null !== $this->verificationToken) {
            $res['verificationToken'] = $this->verificationToken;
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
        if (isset($map['agentId'])) {
            $model->agentId = $map['agentId'];
        }

        if (isset($map['appId'])) {
            $model->appId = $map['appId'];
        }

        if (isset($map['appKey'])) {
            $model->appKey = $map['appKey'];
        }

        if (isset($map['appSecret'])) {
            $model->appSecret = $map['appSecret'];
        }

        if (isset($map['callbackToken'])) {
            $model->callbackToken = $map['callbackToken'];
        }

        if (isset($map['contactSyncSecret'])) {
            $model->contactSyncSecret = $map['contactSyncSecret'];
        }

        if (isset($map['corpId'])) {
            $model->corpId = $map['corpId'];
        }

        if (isset($map['encodingAesKey'])) {
            $model->encodingAesKey = $map['encodingAesKey'];
        }

        if (isset($map['encryptKey'])) {
            $model->encryptKey = $map['encryptKey'];
        }

        if (isset($map['proxyUrl'])) {
            $model->proxyUrl = $map['proxyUrl'];
        }

        if (isset($map['verificationToken'])) {
            $model->verificationToken = $map['verificationToken'];
        }

        return $model;
    }
}
