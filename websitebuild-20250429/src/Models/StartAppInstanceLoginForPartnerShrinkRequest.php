<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class StartAppInstanceLoginForPartnerShrinkRequest extends Model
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
    public $clientToken;

    /**
     * @var string
     */
    public $contractVersion;

    /**
     * @var string
     */
    public $identifierShrink;

    /**
     * @var string
     */
    public $loginAttemptId;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'appId' => 'AppId',
        'bizId' => 'BizId',
        'browserBinding' => 'BrowserBinding',
        'clientToken' => 'ClientToken',
        'contractVersion' => 'ContractVersion',
        'identifierShrink' => 'Identifier',
        'loginAttemptId' => 'LoginAttemptId',
        'type' => 'Type',
    ];

    public function validate()
    {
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

        if (null !== $this->clientToken) {
            $res['ClientToken'] = $this->clientToken;
        }

        if (null !== $this->contractVersion) {
            $res['ContractVersion'] = $this->contractVersion;
        }

        if (null !== $this->identifierShrink) {
            $res['Identifier'] = $this->identifierShrink;
        }

        if (null !== $this->loginAttemptId) {
            $res['LoginAttemptId'] = $this->loginAttemptId;
        }

        if (null !== $this->type) {
            $res['Type'] = $this->type;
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

        if (isset($map['ClientToken'])) {
            $model->clientToken = $map['ClientToken'];
        }

        if (isset($map['ContractVersion'])) {
            $model->contractVersion = $map['ContractVersion'];
        }

        if (isset($map['Identifier'])) {
            $model->identifierShrink = $map['Identifier'];
        }

        if (isset($map['LoginAttemptId'])) {
            $model->loginAttemptId = $map['LoginAttemptId'];
        }

        if (isset($map['Type'])) {
            $model->type = $map['Type'];
        }

        return $model;
    }
}
