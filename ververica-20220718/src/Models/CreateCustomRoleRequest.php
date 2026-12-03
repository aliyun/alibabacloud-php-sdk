<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ververica\V20220718\Models;

use AlibabaCloud\Dara\Model;

class CreateCustomRoleRequest extends Model
{
    /**
     * @var string[]
     */
    public $deniedPolicyIds;

    /**
     * @var string
     */
    public $description;

    /**
     * @var string[]
     */
    public $policyIds;

    /**
     * @var string
     */
    public $roleName;
    protected $_name = [
        'deniedPolicyIds' => 'deniedPolicyIds',
        'description' => 'description',
        'policyIds' => 'policyIds',
        'roleName' => 'roleName',
    ];

    public function validate()
    {
        if (\is_array($this->deniedPolicyIds)) {
            Model::validateArray($this->deniedPolicyIds);
        }
        if (\is_array($this->policyIds)) {
            Model::validateArray($this->policyIds);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->deniedPolicyIds) {
            if (\is_array($this->deniedPolicyIds)) {
                $res['deniedPolicyIds'] = [];
                $n1 = 0;
                foreach ($this->deniedPolicyIds as $item1) {
                    $res['deniedPolicyIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->description) {
            $res['description'] = $this->description;
        }

        if (null !== $this->policyIds) {
            if (\is_array($this->policyIds)) {
                $res['policyIds'] = [];
                $n1 = 0;
                foreach ($this->policyIds as $item1) {
                    $res['policyIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->roleName) {
            $res['roleName'] = $this->roleName;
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
        if (isset($map['deniedPolicyIds'])) {
            if (!empty($map['deniedPolicyIds'])) {
                $model->deniedPolicyIds = [];
                $n1 = 0;
                foreach ($map['deniedPolicyIds'] as $item1) {
                    $model->deniedPolicyIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['description'])) {
            $model->description = $map['description'];
        }

        if (isset($map['policyIds'])) {
            if (!empty($map['policyIds'])) {
                $model->policyIds = [];
                $n1 = 0;
                foreach ($map['policyIds'] as $item1) {
                    $model->policyIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['roleName'])) {
            $model->roleName = $map['roleName'];
        }

        return $model;
    }
}
