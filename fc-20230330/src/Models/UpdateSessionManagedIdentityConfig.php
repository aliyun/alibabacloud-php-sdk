<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\FC\V20230330\Models;

use AlibabaCloud\Dara\Model;

class UpdateSessionManagedIdentityConfig extends Model
{
    /**
     * @var UpdateSessionManagedIdentityOAuthConfig
     */
    public $oauth;
    protected $_name = [
        'oauth' => 'oauth',
    ];

    public function validate()
    {
        if (null !== $this->oauth) {
            $this->oauth->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->oauth) {
            $res['oauth'] = null !== $this->oauth ? $this->oauth->toArray($noStream) : $this->oauth;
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
            $model->oauth = UpdateSessionManagedIdentityOAuthConfig::fromMap($map['oauth']);
        }

        return $model;
    }
}
