<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Edsuser\V20210308\Models;

use AlibabaCloud\Dara\Model;

class GetTenantPasswordStrategyResponseBody extends Model
{
    /**
     * @var string[]
     */
    public $alternativeChars;

    /**
     * @var string
     */
    public $passwordLength;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'alternativeChars' => 'AlternativeChars',
        'passwordLength' => 'PasswordLength',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        if (\is_array($this->alternativeChars)) {
            Model::validateArray($this->alternativeChars);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->alternativeChars) {
            if (\is_array($this->alternativeChars)) {
                $res['AlternativeChars'] = [];
                $n1 = 0;
                foreach ($this->alternativeChars as $item1) {
                    $res['AlternativeChars'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->passwordLength) {
            $res['PasswordLength'] = $this->passwordLength;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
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
        if (isset($map['AlternativeChars'])) {
            if (!empty($map['AlternativeChars'])) {
                $model->alternativeChars = [];
                $n1 = 0;
                foreach ($map['AlternativeChars'] as $item1) {
                    $model->alternativeChars[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['PasswordLength'])) {
            $model->passwordLength = $map['PasswordLength'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        return $model;
    }
}
