<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models;

use AlibabaCloud\Dara\Model;

class RunSessionScanTaskRequest extends Model
{
    /**
     * @var string
     */
    public $appToken;

    /**
     * @var bool
     */
    public $confirmScopeChange;

    /**
     * @var string
     */
    public $definitionId;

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
    public $requestKey;

    /**
     * @var string
     */
    public $tenantId;
    protected $_name = [
        'appToken' => 'appToken',
        'confirmScopeChange' => 'confirmScopeChange',
        'definitionId' => 'definitionId',
        'opsUserCode' => 'opsUserCode',
        'opsUserId' => 'opsUserId',
        'requestKey' => 'requestKey',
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

        if (null !== $this->confirmScopeChange) {
            $res['confirmScopeChange'] = $this->confirmScopeChange;
        }

        if (null !== $this->definitionId) {
            $res['definitionId'] = $this->definitionId;
        }

        if (null !== $this->opsUserCode) {
            $res['opsUserCode'] = $this->opsUserCode;
        }

        if (null !== $this->opsUserId) {
            $res['opsUserId'] = $this->opsUserId;
        }

        if (null !== $this->requestKey) {
            $res['requestKey'] = $this->requestKey;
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

        if (isset($map['confirmScopeChange'])) {
            $model->confirmScopeChange = $map['confirmScopeChange'];
        }

        if (isset($map['definitionId'])) {
            $model->definitionId = $map['definitionId'];
        }

        if (isset($map['opsUserCode'])) {
            $model->opsUserCode = $map['opsUserCode'];
        }

        if (isset($map['opsUserId'])) {
            $model->opsUserId = $map['opsUserId'];
        }

        if (isset($map['requestKey'])) {
            $model->requestKey = $map['requestKey'];
        }

        if (isset($map['tenantId'])) {
            $model->tenantId = $map['tenantId'];
        }

        return $model;
    }
}
