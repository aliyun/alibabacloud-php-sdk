<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ververica\V20220718\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CustomRoleDetail\deniedPolicies;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CustomRoleDetail\policies;

class CustomRoleDetail extends Model
{
    /**
     * @var int
     */
    public $createdAt;

    /**
     * @var deniedPolicies[]
     */
    public $deniedPolicies;

    /**
     * @var string
     */
    public $description;

    /**
     * @var int
     */
    public $modifiedAt;

    /**
     * @var string
     */
    public $namespace;

    /**
     * @var policies[]
     */
    public $policies;

    /**
     * @var bool
     */
    public $preDefined;

    /**
     * @var string
     */
    public $roleId;

    /**
     * @var string
     */
    public $roleName;

    /**
     * @var string
     */
    public $workspace;
    protected $_name = [
        'createdAt' => 'createdAt',
        'deniedPolicies' => 'deniedPolicies',
        'description' => 'description',
        'modifiedAt' => 'modifiedAt',
        'namespace' => 'namespace',
        'policies' => 'policies',
        'preDefined' => 'preDefined',
        'roleId' => 'roleId',
        'roleName' => 'roleName',
        'workspace' => 'workspace',
    ];

    public function validate()
    {
        if (\is_array($this->deniedPolicies)) {
            Model::validateArray($this->deniedPolicies);
        }
        if (\is_array($this->policies)) {
            Model::validateArray($this->policies);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->createdAt) {
            $res['createdAt'] = $this->createdAt;
        }

        if (null !== $this->deniedPolicies) {
            if (\is_array($this->deniedPolicies)) {
                $res['deniedPolicies'] = [];
                $n1 = 0;
                foreach ($this->deniedPolicies as $item1) {
                    $res['deniedPolicies'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->description) {
            $res['description'] = $this->description;
        }

        if (null !== $this->modifiedAt) {
            $res['modifiedAt'] = $this->modifiedAt;
        }

        if (null !== $this->namespace) {
            $res['namespace'] = $this->namespace;
        }

        if (null !== $this->policies) {
            if (\is_array($this->policies)) {
                $res['policies'] = [];
                $n1 = 0;
                foreach ($this->policies as $item1) {
                    $res['policies'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->preDefined) {
            $res['preDefined'] = $this->preDefined;
        }

        if (null !== $this->roleId) {
            $res['roleId'] = $this->roleId;
        }

        if (null !== $this->roleName) {
            $res['roleName'] = $this->roleName;
        }

        if (null !== $this->workspace) {
            $res['workspace'] = $this->workspace;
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
        if (isset($map['createdAt'])) {
            $model->createdAt = $map['createdAt'];
        }

        if (isset($map['deniedPolicies'])) {
            if (!empty($map['deniedPolicies'])) {
                $model->deniedPolicies = [];
                $n1 = 0;
                foreach ($map['deniedPolicies'] as $item1) {
                    $model->deniedPolicies[$n1] = deniedPolicies::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['description'])) {
            $model->description = $map['description'];
        }

        if (isset($map['modifiedAt'])) {
            $model->modifiedAt = $map['modifiedAt'];
        }

        if (isset($map['namespace'])) {
            $model->namespace = $map['namespace'];
        }

        if (isset($map['policies'])) {
            if (!empty($map['policies'])) {
                $model->policies = [];
                $n1 = 0;
                foreach ($map['policies'] as $item1) {
                    $model->policies[$n1] = policies::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['preDefined'])) {
            $model->preDefined = $map['preDefined'];
        }

        if (isset($map['roleId'])) {
            $model->roleId = $map['roleId'];
        }

        if (isset($map['roleName'])) {
            $model->roleName = $map['roleName'];
        }

        if (isset($map['workspace'])) {
            $model->workspace = $map['workspace'];
        }

        return $model;
    }
}
