<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\STAROps\V20260428\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\STAROps\V20260428\Models\GetMissionResponseBody\blueprint;
use AlibabaCloud\SDK\STAROps\V20260428\Models\GetMissionResponseBody\configuration;
use AlibabaCloud\SDK\STAROps\V20260428\Models\GetMissionResponseBody\notification;
use AlibabaCloud\SDK\STAROps\V20260428\Models\GetMissionResponseBody\notificationPolicy;

class GetMissionResponseBody extends Model
{
    /**
     * @var blueprint
     */
    public $blueprint;

    /**
     * @var configuration
     */
    public $configuration;

    /**
     * @var string
     */
    public $createTime;

    /**
     * @var string
     */
    public $description;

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
     * @var notification
     */
    public $notification;

    /**
     * @var notificationPolicy
     */
    public $notificationPolicy;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string
     */
    public $updateTime;

    /**
     * @var mixed[]
     */
    public $variables;
    protected $_name = [
        'blueprint' => 'blueprint',
        'configuration' => 'configuration',
        'createTime' => 'createTime',
        'description' => 'description',
        'digitalEmployeeName' => 'digitalEmployeeName',
        'displayName' => 'displayName',
        'enabled' => 'enabled',
        'name' => 'name',
        'notification' => 'notification',
        'notificationPolicy' => 'notificationPolicy',
        'requestId' => 'requestId',
        'updateTime' => 'updateTime',
        'variables' => 'variables',
    ];

    public function validate()
    {
        if (null !== $this->blueprint) {
            $this->blueprint->validate();
        }
        if (null !== $this->configuration) {
            $this->configuration->validate();
        }
        if (null !== $this->notification) {
            $this->notification->validate();
        }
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
        if (null !== $this->blueprint) {
            $res['blueprint'] = null !== $this->blueprint ? $this->blueprint->toArray($noStream) : $this->blueprint;
        }

        if (null !== $this->configuration) {
            $res['configuration'] = null !== $this->configuration ? $this->configuration->toArray($noStream) : $this->configuration;
        }

        if (null !== $this->createTime) {
            $res['createTime'] = $this->createTime;
        }

        if (null !== $this->description) {
            $res['description'] = $this->description;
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

        if (null !== $this->notification) {
            $res['notification'] = null !== $this->notification ? $this->notification->toArray($noStream) : $this->notification;
        }

        if (null !== $this->notificationPolicy) {
            $res['notificationPolicy'] = null !== $this->notificationPolicy ? $this->notificationPolicy->toArray($noStream) : $this->notificationPolicy;
        }

        if (null !== $this->requestId) {
            $res['requestId'] = $this->requestId;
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
        if (isset($map['blueprint'])) {
            $model->blueprint = blueprint::fromMap($map['blueprint']);
        }

        if (isset($map['configuration'])) {
            $model->configuration = configuration::fromMap($map['configuration']);
        }

        if (isset($map['createTime'])) {
            $model->createTime = $map['createTime'];
        }

        if (isset($map['description'])) {
            $model->description = $map['description'];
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

        if (isset($map['notification'])) {
            $model->notification = notification::fromMap($map['notification']);
        }

        if (isset($map['notificationPolicy'])) {
            $model->notificationPolicy = notificationPolicy::fromMap($map['notificationPolicy']);
        }

        if (isset($map['requestId'])) {
            $model->requestId = $map['requestId'];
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
