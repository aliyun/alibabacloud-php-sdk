<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetTestObjectResponseBody\data;

use AlibabaCloud\Dara\Model;

class accessConfigs extends Model
{
    /**
     * @var string
     */
    public $authType;

    /**
     * @var string
     */
    public $environment;

    /**
     * @var bool
     */
    public $hasCredentialRefs;

    /**
     * @var string
     */
    public $key;

    /**
     * @var string
     */
    public $method;

    /**
     * @var string
     */
    public $name;
    protected $_name = [
        'authType' => 'AuthType',
        'environment' => 'Environment',
        'hasCredentialRefs' => 'HasCredentialRefs',
        'key' => 'Key',
        'method' => 'Method',
        'name' => 'Name',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->authType) {
            $res['AuthType'] = $this->authType;
        }

        if (null !== $this->environment) {
            $res['Environment'] = $this->environment;
        }

        if (null !== $this->hasCredentialRefs) {
            $res['HasCredentialRefs'] = $this->hasCredentialRefs;
        }

        if (null !== $this->key) {
            $res['Key'] = $this->key;
        }

        if (null !== $this->method) {
            $res['Method'] = $this->method;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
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
        if (isset($map['AuthType'])) {
            $model->authType = $map['AuthType'];
        }

        if (isset($map['Environment'])) {
            $model->environment = $map['Environment'];
        }

        if (isset($map['HasCredentialRefs'])) {
            $model->hasCredentialRefs = $map['HasCredentialRefs'];
        }

        if (isset($map['Key'])) {
            $model->key = $map['Key'];
        }

        if (isset($map['Method'])) {
            $model->method = $map['Method'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        return $model;
    }
}
