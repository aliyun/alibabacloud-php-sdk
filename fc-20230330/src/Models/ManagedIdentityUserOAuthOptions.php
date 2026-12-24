<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\FC\V20230330\Models;

use AlibabaCloud\Dara\Model;

class ManagedIdentityUserOAuthOptions extends Model
{
    /**
     * @var mixed[]
     */
    public $customParameters;

    /**
     * @var string[]
     */
    public $scopes;
    protected $_name = [
        'customParameters' => 'customParameters',
        'scopes' => 'scopes',
    ];

    public function validate()
    {
        if (\is_array($this->customParameters)) {
            Model::validateArray($this->customParameters);
        }
        if (\is_array($this->scopes)) {
            Model::validateArray($this->scopes);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->customParameters) {
            if (\is_array($this->customParameters)) {
                $res['customParameters'] = [];
                foreach ($this->customParameters as $key1 => $value1) {
                    $res['customParameters'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->scopes) {
            if (\is_array($this->scopes)) {
                $res['scopes'] = [];
                $n1 = 0;
                foreach ($this->scopes as $item1) {
                    $res['scopes'][$n1] = $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['customParameters'])) {
            if (!empty($map['customParameters'])) {
                $model->customParameters = [];
                foreach ($map['customParameters'] as $key1 => $value1) {
                    $model->customParameters[$key1] = $value1;
                }
            }
        }

        if (isset($map['scopes'])) {
            if (!empty($map['scopes'])) {
                $model->scopes = [];
                $n1 = 0;
                foreach ($map['scopes'] as $item1) {
                    $model->scopes[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
