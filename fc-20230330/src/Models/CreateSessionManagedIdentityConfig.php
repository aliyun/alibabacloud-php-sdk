<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\FC\V20230330\Models;

use AlibabaCloud\Dara\Model;

class CreateSessionManagedIdentityConfig extends Model
{
    /**
     * @var CreateSessionManagedIdentityOAuthConfig
     */
    public $oauth;

    /**
     * @var CreateSessionManagedIdentityRoleConfig
     */
    public $role;

    /**
     * @var string
     */
    public $workloadIdentityName;
    protected $_name = [
        'oauth' => 'oauth',
        'role' => 'role',
        'workloadIdentityName' => 'workloadIdentityName',
    ];

    public function validate()
    {
        if (null !== $this->oauth) {
            $this->oauth->validate();
        }
        if (null !== $this->role) {
            $this->role->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->oauth) {
            $res['oauth'] = null !== $this->oauth ? $this->oauth->toArray($noStream) : $this->oauth;
        }

        if (null !== $this->role) {
            $res['role'] = null !== $this->role ? $this->role->toArray($noStream) : $this->role;
        }

        if (null !== $this->workloadIdentityName) {
            $res['workloadIdentityName'] = $this->workloadIdentityName;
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
        if (isset($map['oauth'])) {
            $model->oauth = CreateSessionManagedIdentityOAuthConfig::fromMap($map['oauth']);
        }

        if (isset($map['role'])) {
            $model->role = CreateSessionManagedIdentityRoleConfig::fromMap($map['role']);
        }

        if (isset($map['workloadIdentityName'])) {
            $model->workloadIdentityName = $map['workloadIdentityName'];
        }

        return $model;
    }
}
