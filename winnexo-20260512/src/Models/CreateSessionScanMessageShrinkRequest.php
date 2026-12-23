<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models;

use AlibabaCloud\Dara\Model;

class CreateSessionScanMessageShrinkRequest extends Model
{
    /**
     * @var string
     */
    public $appToken;

    /**
     * @var string
     */
    public $confirmationTurnId;

    /**
     * @var string
     */
    public $content;

    /**
     * @var string
     */
    public $opsUserCode;

    /**
     * @var string
     */
    public $opsUserId;

    /**
     * @var string
     */
    public $referenceFileIdsShrink;

    /**
     * @var string
     */
    public $requestKey;

    /**
     * @var string
     */
    public $segmentsShrink;

    /**
     * @var string
     */
    public $skillCodesShrink;

    /**
     * @var string
     */
    public $targetSkillCode;

    /**
     * @var string
     */
    public $taskKey;

    /**
     * @var string
     */
    public $tenantId;
    protected $_name = [
        'appToken' => 'appToken',
        'confirmationTurnId' => 'confirmationTurnId',
        'content' => 'content',
        'opsUserCode' => 'opsUserCode',
        'opsUserId' => 'opsUserId',
        'referenceFileIdsShrink' => 'referenceFileIds',
        'requestKey' => 'requestKey',
        'segmentsShrink' => 'segments',
        'skillCodesShrink' => 'skillCodes',
        'targetSkillCode' => 'targetSkillCode',
        'taskKey' => 'taskKey',
        'tenantId' => 'tenantId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->appToken) {
            $res['appToken'] = $this->appToken;
        }

        if (null !== $this->confirmationTurnId) {
            $res['confirmationTurnId'] = $this->confirmationTurnId;
        }

        if (null !== $this->content) {
            $res['content'] = $this->content;
        }

        if (null !== $this->opsUserCode) {
            $res['opsUserCode'] = $this->opsUserCode;
        }

        if (null !== $this->opsUserId) {
            $res['opsUserId'] = $this->opsUserId;
        }

        if (null !== $this->referenceFileIdsShrink) {
            $res['referenceFileIds'] = $this->referenceFileIdsShrink;
        }

        if (null !== $this->requestKey) {
            $res['requestKey'] = $this->requestKey;
        }

        if (null !== $this->segmentsShrink) {
            $res['segments'] = $this->segmentsShrink;
        }

        if (null !== $this->skillCodesShrink) {
            $res['skillCodes'] = $this->skillCodesShrink;
        }

        if (null !== $this->targetSkillCode) {
            $res['targetSkillCode'] = $this->targetSkillCode;
        }

        if (null !== $this->taskKey) {
            $res['taskKey'] = $this->taskKey;
        }

        if (null !== $this->tenantId) {
            $res['tenantId'] = $this->tenantId;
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
        if (isset($map['appToken'])) {
            $model->appToken = $map['appToken'];
        }

        if (isset($map['confirmationTurnId'])) {
            $model->confirmationTurnId = $map['confirmationTurnId'];
        }

        if (isset($map['content'])) {
            $model->content = $map['content'];
        }

        if (isset($map['opsUserCode'])) {
            $model->opsUserCode = $map['opsUserCode'];
        }

        if (isset($map['opsUserId'])) {
            $model->opsUserId = $map['opsUserId'];
        }

        if (isset($map['referenceFileIds'])) {
            $model->referenceFileIdsShrink = $map['referenceFileIds'];
        }

        if (isset($map['requestKey'])) {
            $model->requestKey = $map['requestKey'];
        }

        if (isset($map['segments'])) {
            $model->segmentsShrink = $map['segments'];
        }

        if (isset($map['skillCodes'])) {
            $model->skillCodesShrink = $map['skillCodes'];
        }

        if (isset($map['targetSkillCode'])) {
            $model->targetSkillCode = $map['targetSkillCode'];
        }

        if (isset($map['taskKey'])) {
            $model->taskKey = $map['taskKey'];
        }

        if (isset($map['tenantId'])) {
            $model->tenantId = $map['tenantId'];
        }

        return $model;
    }
}
