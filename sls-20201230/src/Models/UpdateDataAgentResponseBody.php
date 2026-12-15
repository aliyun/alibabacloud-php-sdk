<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sls\V20201230\Models;

use AlibabaCloud\Dara\Model;

class UpdateDataAgentResponseBody extends Model
{
    /**
     * @var string[]
     */
    public $contextModels;

    /**
     * @var string
     */
    public $createdAt;

    /**
     * @var string
     */
    public $description;

    /**
     * @var string
     */
    public $displayName;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $roleArn;

    /**
     * @var string
     */
    public $systemPrompt;

    /**
     * @var string
     */
    public $updatedAt;

    /**
     * @var string
     */
    public $userId;
    protected $_name = [
        'contextModels' => 'contextModels',
        'createdAt' => 'createdAt',
        'description' => 'description',
        'displayName' => 'displayName',
        'name' => 'name',
        'roleArn' => 'roleArn',
        'systemPrompt' => 'systemPrompt',
        'updatedAt' => 'updatedAt',
        'userId' => 'userId',
    ];

    public function validate()
    {
        if (\is_array($this->contextModels)) {
            Model::validateArray($this->contextModels);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->contextModels) {
            if (\is_array($this->contextModels)) {
                $res['contextModels'] = [];
                $n1 = 0;
                foreach ($this->contextModels as $item1) {
                    $res['contextModels'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->createdAt) {
            $res['createdAt'] = $this->createdAt;
        }

        if (null !== $this->description) {
            $res['description'] = $this->description;
        }

        if (null !== $this->displayName) {
            $res['displayName'] = $this->displayName;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->roleArn) {
            $res['roleArn'] = $this->roleArn;
        }

        if (null !== $this->systemPrompt) {
            $res['systemPrompt'] = $this->systemPrompt;
        }

        if (null !== $this->updatedAt) {
            $res['updatedAt'] = $this->updatedAt;
        }

        if (null !== $this->userId) {
            $res['userId'] = $this->userId;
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
        if (isset($map['contextModels'])) {
            if (!empty($map['contextModels'])) {
                $model->contextModels = [];
                $n1 = 0;
                foreach ($map['contextModels'] as $item1) {
                    $model->contextModels[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['createdAt'])) {
            $model->createdAt = $map['createdAt'];
        }

        if (isset($map['description'])) {
            $model->description = $map['description'];
        }

        if (isset($map['displayName'])) {
            $model->displayName = $map['displayName'];
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['roleArn'])) {
            $model->roleArn = $map['roleArn'];
        }

        if (isset($map['systemPrompt'])) {
            $model->systemPrompt = $map['systemPrompt'];
        }

        if (isset($map['updatedAt'])) {
            $model->updatedAt = $map['updatedAt'];
        }

        if (isset($map['userId'])) {
            $model->userId = $map['userId'];
        }

        return $model;
    }
}
