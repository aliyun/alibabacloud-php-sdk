<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\STAROps\V20260428\Models\ListMissionsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\STAROps\V20260428\Models\ListMissionsResponseBody\missions\notificationPolicy;

class missions extends Model
{
    /**
     * @var string
     */
    public $cloudProduct;

    /**
     * @var string
     */
    public $createTime;

    /**
     * @var string
     */
    public $digitalEmployeeName;

    /**
     * @var string
     */
    public $displayName;

    /**
     * @var bool
     */
    public $enabled;

    /**
     * @var string
     */
    public $name;

    /**
     * @var notificationPolicy
     */
    public $notificationPolicy;

    /**
     * @var string
     */
    public $updateTime;

    /**
     * @var mixed[]
     */
    public $variables;
    protected $_name = [
        'cloudProduct' => 'cloudProduct',
        'createTime' => 'createTime',
        'digitalEmployeeName' => 'digitalEmployeeName',
        'displayName' => 'displayName',
        'enabled' => 'enabled',
        'name' => 'name',
        'notificationPolicy' => 'notificationPolicy',
        'updateTime' => 'updateTime',
        'variables' => 'variables',
    ];

    public function validate()
    {
        if (null !== $this->notificationPolicy) {
            $this->notificationPolicy->validate();
        }
        if (\is_array($this->variables)) {
            Model::validateArray($this->variables);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->cloudProduct) {
            $res['cloudProduct'] = $this->cloudProduct;
        }

        if (null !== $this->createTime) {
            $res['createTime'] = $this->createTime;
        }

        if (null !== $this->digitalEmployeeName) {
            $res['digitalEmployeeName'] = $this->digitalEmployeeName;
        }

        if (null !== $this->displayName) {
            $res['displayName'] = $this->displayName;
        }

        if (null !== $this->enabled) {
            $res['enabled'] = $this->enabled;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->notificationPolicy) {
            $res['notificationPolicy'] = null !== $this->notificationPolicy ? $this->notificationPolicy->toArray($noStream) : $this->notificationPolicy;
        }

        if (null !== $this->updateTime) {
            $res['updateTime'] = $this->updateTime;
        }

        if (null !== $this->variables) {
            if (\is_array($this->variables)) {
                $res['variables'] = [];
                foreach ($this->variables as $key1 => $value1) {
                    $res['variables'][$key1] = $value1;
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
        if (isset($map['cloudProduct'])) {
            $model->cloudProduct = $map['cloudProduct'];
        }

        if (isset($map['createTime'])) {
            $model->createTime = $map['createTime'];
        }

        if (isset($map['digitalEmployeeName'])) {
            $model->digitalEmployeeName = $map['digitalEmployeeName'];
        }

        if (isset($map['displayName'])) {
            $model->displayName = $map['displayName'];
        }

        if (isset($map['enabled'])) {
            $model->enabled = $map['enabled'];
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['notificationPolicy'])) {
            $model->notificationPolicy = notificationPolicy::fromMap($map['notificationPolicy']);
        }

        if (isset($map['updateTime'])) {
            $model->updateTime = $map['updateTime'];
        }

        if (isset($map['variables'])) {
            if (!empty($map['variables'])) {
                $model->variables = [];
                foreach ($map['variables'] as $key1 => $value1) {
                    $model->variables[$key1] = $value1;
                }
            }
        }

        return $model;
    }
}
