<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\WinNexo\V20260512\Models\CreateSessionScanMessageRequest\segments;

class CreateSessionScanMessageRequest extends Model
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
     * @var string[]
     */
    public $referenceFileIds;

    /**
     * @var string
     */
    public $requestKey;

    /**
     * @var segments[]
     */
    public $segments;

    /**
     * @var string[]
     */
    public $skillCodes;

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
        'referenceFileIds' => 'referenceFileIds',
        'requestKey' => 'requestKey',
        'segments' => 'segments',
        'skillCodes' => 'skillCodes',
        'targetSkillCode' => 'targetSkillCode',
        'taskKey' => 'taskKey',
        'tenantId' => 'tenantId',
    ];

    public function validate()
    {
        if (\is_array($this->referenceFileIds)) {
            Model::validateArray($this->referenceFileIds);
        }
        if (\is_array($this->segments)) {
            Model::validateArray($this->segments);
        }
        if (\is_array($this->skillCodes)) {
            Model::validateArray($this->skillCodes);
        }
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

        if (null !== $this->referenceFileIds) {
            if (\is_array($this->referenceFileIds)) {
                $res['referenceFileIds'] = [];
                $n1 = 0;
                foreach ($this->referenceFileIds as $item1) {
                    $res['referenceFileIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->requestKey) {
            $res['requestKey'] = $this->requestKey;
        }

        if (null !== $this->segments) {
            if (\is_array($this->segments)) {
                $res['segments'] = [];
                $n1 = 0;
                foreach ($this->segments as $item1) {
                    $res['segments'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->skillCodes) {
            if (\is_array($this->skillCodes)) {
                $res['skillCodes'] = [];
                $n1 = 0;
                foreach ($this->skillCodes as $item1) {
                    $res['skillCodes'][$n1] = $item1;
                    ++$n1;
                }
            }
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
            if (!empty($map['referenceFileIds'])) {
                $model->referenceFileIds = [];
                $n1 = 0;
                foreach ($map['referenceFileIds'] as $item1) {
                    $model->referenceFileIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['requestKey'])) {
            $model->requestKey = $map['requestKey'];
        }

        if (isset($map['segments'])) {
            if (!empty($map['segments'])) {
                $model->segments = [];
                $n1 = 0;
                foreach ($map['segments'] as $item1) {
                    $model->segments[$n1] = segments::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['skillCodes'])) {
            if (!empty($map['skillCodes'])) {
                $model->skillCodes = [];
                $n1 = 0;
                foreach ($map['skillCodes'] as $item1) {
                    $model->skillCodes[$n1] = $item1;
                    ++$n1;
                }
            }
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
