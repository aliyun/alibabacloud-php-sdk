<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAppLoginMethodsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAppLoginMethodsResponseBody\module\loginMethods;

class module extends Model
{
    /**
     * @var loginMethods[]
     */
    public $loginMethods;

    /**
     * @var string[]
     */
    public $supportedTypes;
    protected $_name = [
        'loginMethods' => 'LoginMethods',
        'supportedTypes' => 'SupportedTypes',
    ];

    public function validate()
    {
        if (\is_array($this->loginMethods)) {
            Model::validateArray($this->loginMethods);
        }
        if (\is_array($this->supportedTypes)) {
            Model::validateArray($this->supportedTypes);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->loginMethods) {
            if (\is_array($this->loginMethods)) {
                $res['LoginMethods'] = [];
                $n1 = 0;
                foreach ($this->loginMethods as $item1) {
                    $res['LoginMethods'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->supportedTypes) {
            if (\is_array($this->supportedTypes)) {
                $res['SupportedTypes'] = [];
                $n1 = 0;
                foreach ($this->supportedTypes as $item1) {
                    $res['SupportedTypes'][$n1] = $item1;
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
        if (isset($map['LoginMethods'])) {
            if (!empty($map['LoginMethods'])) {
                $model->loginMethods = [];
                $n1 = 0;
                foreach ($map['LoginMethods'] as $item1) {
                    $model->loginMethods[$n1] = loginMethods::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['SupportedTypes'])) {
            if (!empty($map['SupportedTypes'])) {
                $model->supportedTypes = [];
                $n1 = 0;
                foreach ($map['SupportedTypes'] as $item1) {
                    $model->supportedTypes[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
