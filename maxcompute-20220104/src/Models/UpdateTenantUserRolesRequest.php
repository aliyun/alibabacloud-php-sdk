<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models;

use AlibabaCloud\Dara\Model;

class UpdateTenantUserRolesRequest extends Model
{
    /**
     * @var string
     */
    public $accountId;

    /**
     * @var string[]
     */
    public $grant;

    /**
     * @var string[]
     */
    public $revoke;
    protected $_name = [
        'accountId' => 'accountId',
        'grant' => 'grant',
        'revoke' => 'revoke',
    ];

    public function validate()
    {
        if (\is_array($this->grant)) {
            Model::validateArray($this->grant);
        }
        if (\is_array($this->revoke)) {
            Model::validateArray($this->revoke);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->accountId) {
            $res['accountId'] = $this->accountId;
        }

        if (null !== $this->grant) {
            if (\is_array($this->grant)) {
                $res['grant'] = [];
                $n1 = 0;
                foreach ($this->grant as $item1) {
                    $res['grant'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->revoke) {
            if (\is_array($this->revoke)) {
                $res['revoke'] = [];
                $n1 = 0;
                foreach ($this->revoke as $item1) {
                    $res['revoke'][$n1] = $item1;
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
        if (isset($map['accountId'])) {
            $model->accountId = $map['accountId'];
        }

        if (isset($map['grant'])) {
            if (!empty($map['grant'])) {
                $model->grant = [];
                $n1 = 0;
                foreach ($map['grant'] as $item1) {
                    $model->grant[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['revoke'])) {
            if (!empty($map['revoke'])) {
                $model->revoke = [];
                $n1 = 0;
                foreach ($map['revoke'] as $item1) {
                    $model->revoke[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
