<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\FC\V20230330\Models;

use AlibabaCloud\Dara\Model;

class UpdateSessionManagedIdentityOAuthConfig extends Model
{
    /**
     * @var ManagedIdentityOAuthAuthorizationContext
     */
    public $authorizationContext;

    /**
     * @var ManagedIdentityOAuthOptions[]
     */
    public $m2mOptions;

    /**
     * @var ManagedIdentityUserOAuthOptions[]
     */
    public $userFederationOptions;

    /**
     * @var string
     */
    public $userId;

    /**
     * @var string
     */
    public $userToken;
    protected $_name = [
        'authorizationContext' => 'authorizationContext',
        'm2mOptions' => 'm2mOptions',
        'userFederationOptions' => 'userFederationOptions',
        'userId' => 'userId',
        'userToken' => 'userToken',
    ];

    public function validate()
    {
        if (null !== $this->authorizationContext) {
            $this->authorizationContext->validate();
        }
        if (\is_array($this->m2mOptions)) {
            Model::validateArray($this->m2mOptions);
        }
        if (\is_array($this->userFederationOptions)) {
            Model::validateArray($this->userFederationOptions);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->authorizationContext) {
            $res['authorizationContext'] = null !== $this->authorizationContext ? $this->authorizationContext->toArray($noStream) : $this->authorizationContext;
        }

        if (null !== $this->m2mOptions) {
            if (\is_array($this->m2mOptions)) {
                $res['m2mOptions'] = [];
                foreach ($this->m2mOptions as $key1 => $value1) {
                    $res['m2mOptions'][$key1] = null !== $value1 ? $value1->toArray($noStream) : $value1;
                }
            }
        }

        if (null !== $this->userFederationOptions) {
            if (\is_array($this->userFederationOptions)) {
                $res['userFederationOptions'] = [];
                foreach ($this->userFederationOptions as $key1 => $value1) {
                    $res['userFederationOptions'][$key1] = null !== $value1 ? $value1->toArray($noStream) : $value1;
                }
            }
        }

        if (null !== $this->userId) {
            $res['userId'] = $this->userId;
        }

        if (null !== $this->userToken) {
            $res['userToken'] = $this->userToken;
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
        if (isset($map['authorizationContext'])) {
            $model->authorizationContext = ManagedIdentityOAuthAuthorizationContext::fromMap($map['authorizationContext']);
        }

        if (isset($map['m2mOptions'])) {
            if (!empty($map['m2mOptions'])) {
                $model->m2mOptions = [];
                foreach ($map['m2mOptions'] as $key1 => $value1) {
                    $model->m2mOptions[$key1] = ManagedIdentityOAuthOptions::fromMap($value1);
                }
            }
        }

        if (isset($map['userFederationOptions'])) {
            if (!empty($map['userFederationOptions'])) {
                $model->userFederationOptions = [];
                foreach ($map['userFederationOptions'] as $key1 => $value1) {
                    $model->userFederationOptions[$key1] = ManagedIdentityUserOAuthOptions::fromMap($value1);
                }
            }
        }

        if (isset($map['userId'])) {
            $model->userId = $map['userId'];
        }

        if (isset($map['userToken'])) {
            $model->userToken = $map['userToken'];
        }

        return $model;
    }
}
