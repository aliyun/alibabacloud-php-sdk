<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class VerifyAppInstanceLoginForPartnerRequest extends Model
{
    /**
     * @var string
     */
    public $appId;

    /**
     * @var string
     */
    public $bizId;

    /**
     * @var string
     */
    public $browserBinding;

    /**
     * @var string
     */
    public $challengeId;

    /**
     * @var string
     */
    public $clientToken;

    /**
     * @var string
     */
    public $contractVersion;

    /**
     * @var int
     */
    public $expectedGeneration;

    /**
     * @var string
     */
    public $flowId;

    /**
     * @var string[]
     */
    public $input;

    /**
     * @var string
     */
    public $loginAttemptId;

    /**
     * @var string
     */
    public $method;

    /**
     * @var string[]
     */
    public $proof;

    /**
     * @var bool
     */
    public $remember;

    /**
     * @var string
     */
    public $step;
    protected $_name = [
        'appId' => 'AppId',
        'bizId' => 'BizId',
        'browserBinding' => 'BrowserBinding',
        'challengeId' => 'ChallengeId',
        'clientToken' => 'ClientToken',
        'contractVersion' => 'ContractVersion',
        'expectedGeneration' => 'ExpectedGeneration',
        'flowId' => 'FlowId',
        'input' => 'Input',
        'loginAttemptId' => 'LoginAttemptId',
        'method' => 'Method',
        'proof' => 'Proof',
        'remember' => 'Remember',
        'step' => 'Step',
    ];

    public function validate()
    {
        if (\is_array($this->input)) {
            Model::validateArray($this->input);
        }
        if (\is_array($this->proof)) {
            Model::validateArray($this->proof);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->appId) {
            $res['AppId'] = $this->appId;
        }

        if (null !== $this->bizId) {
            $res['BizId'] = $this->bizId;
        }

        if (null !== $this->browserBinding) {
            $res['BrowserBinding'] = $this->browserBinding;
        }

        if (null !== $this->challengeId) {
            $res['ChallengeId'] = $this->challengeId;
        }

        if (null !== $this->clientToken) {
            $res['ClientToken'] = $this->clientToken;
        }

        if (null !== $this->contractVersion) {
            $res['ContractVersion'] = $this->contractVersion;
        }

        if (null !== $this->expectedGeneration) {
            $res['ExpectedGeneration'] = $this->expectedGeneration;
        }

        if (null !== $this->flowId) {
            $res['FlowId'] = $this->flowId;
        }

        if (null !== $this->input) {
            if (\is_array($this->input)) {
                $res['Input'] = [];
                foreach ($this->input as $key1 => $value1) {
                    $res['Input'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->loginAttemptId) {
            $res['LoginAttemptId'] = $this->loginAttemptId;
        }

        if (null !== $this->method) {
            $res['Method'] = $this->method;
        }

        if (null !== $this->proof) {
            if (\is_array($this->proof)) {
                $res['Proof'] = [];
                foreach ($this->proof as $key1 => $value1) {
                    $res['Proof'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->remember) {
            $res['Remember'] = $this->remember;
        }

        if (null !== $this->step) {
            $res['Step'] = $this->step;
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
        if (isset($map['AppId'])) {
            $model->appId = $map['AppId'];
        }

        if (isset($map['BizId'])) {
            $model->bizId = $map['BizId'];
        }

        if (isset($map['BrowserBinding'])) {
            $model->browserBinding = $map['BrowserBinding'];
        }

        if (isset($map['ChallengeId'])) {
            $model->challengeId = $map['ChallengeId'];
        }

        if (isset($map['ClientToken'])) {
            $model->clientToken = $map['ClientToken'];
        }

        if (isset($map['ContractVersion'])) {
            $model->contractVersion = $map['ContractVersion'];
        }

        if (isset($map['ExpectedGeneration'])) {
            $model->expectedGeneration = $map['ExpectedGeneration'];
        }

        if (isset($map['FlowId'])) {
            $model->flowId = $map['FlowId'];
        }

        if (isset($map['Input'])) {
            if (!empty($map['Input'])) {
                $model->input = [];
                foreach ($map['Input'] as $key1 => $value1) {
                    $model->input[$key1] = $value1;
                }
            }
        }

        if (isset($map['LoginAttemptId'])) {
            $model->loginAttemptId = $map['LoginAttemptId'];
        }

        if (isset($map['Method'])) {
            $model->method = $map['Method'];
        }

        if (isset($map['Proof'])) {
            if (!empty($map['Proof'])) {
                $model->proof = [];
                foreach ($map['Proof'] as $key1 => $value1) {
                    $model->proof[$key1] = $value1;
                }
            }
        }

        if (isset($map['Remember'])) {
            $model->remember = $map['Remember'];
        }

        if (isset($map['Step'])) {
            $model->step = $map['Step'];
        }

        return $model;
    }
}
