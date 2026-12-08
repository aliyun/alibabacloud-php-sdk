<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentLoop\V20260520\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\Gym\assets;

class Gym extends Model
{
    /**
     * @var GymAction[]
     */
    public $actions;

    /**
     * @var assets
     */
    public $assets;

    /**
     * @var mixed[]
     */
    public $config;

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
    public $desiredState;

    /**
     * @var string
     */
    public $displayName;

    /**
     * @var string
     */
    public $gymId;

    /**
     * @var string
     */
    public $healthCode;

    /**
     * @var string
     */
    public $lastSeenAt;

    /**
     * @var int
     */
    public $maxConcurrency;

    /**
     * @var string
     */
    public $occupancy;

    /**
     * @var string
     */
    public $occupiedBy;

    /**
     * @var mixed[]
     */
    public $runtimeInfo;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $type;

    /**
     * @var string
     */
    public $updateTime;
    protected $_name = [
        'actions' => 'actions',
        'assets' => 'assets',
        'config' => 'config',
        'createTime' => 'createTime',
        'description' => 'description',
        'desiredState' => 'desiredState',
        'displayName' => 'displayName',
        'gymId' => 'gymId',
        'healthCode' => 'healthCode',
        'lastSeenAt' => 'lastSeenAt',
        'maxConcurrency' => 'maxConcurrency',
        'occupancy' => 'occupancy',
        'occupiedBy' => 'occupiedBy',
        'runtimeInfo' => 'runtimeInfo',
        'status' => 'status',
        'type' => 'type',
        'updateTime' => 'updateTime',
    ];

    public function validate()
    {
        if (\is_array($this->actions)) {
            Model::validateArray($this->actions);
        }
        if (null !== $this->assets) {
            $this->assets->validate();
        }
        if (\is_array($this->config)) {
            Model::validateArray($this->config);
        }
        if (\is_array($this->runtimeInfo)) {
            Model::validateArray($this->runtimeInfo);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->actions) {
            if (\is_array($this->actions)) {
                $res['actions'] = [];
                $n1 = 0;
                foreach ($this->actions as $item1) {
                    $res['actions'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->assets) {
            $res['assets'] = null !== $this->assets ? $this->assets->toArray($noStream) : $this->assets;
        }

        if (null !== $this->config) {
            if (\is_array($this->config)) {
                $res['config'] = [];
                foreach ($this->config as $key1 => $value1) {
                    $res['config'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->createTime) {
            $res['createTime'] = $this->createTime;
        }

        if (null !== $this->description) {
            $res['description'] = $this->description;
        }

        if (null !== $this->desiredState) {
            $res['desiredState'] = $this->desiredState;
        }

        if (null !== $this->displayName) {
            $res['displayName'] = $this->displayName;
        }

        if (null !== $this->gymId) {
            $res['gymId'] = $this->gymId;
        }

        if (null !== $this->healthCode) {
            $res['healthCode'] = $this->healthCode;
        }

        if (null !== $this->lastSeenAt) {
            $res['lastSeenAt'] = $this->lastSeenAt;
        }

        if (null !== $this->maxConcurrency) {
            $res['maxConcurrency'] = $this->maxConcurrency;
        }

        if (null !== $this->occupancy) {
            $res['occupancy'] = $this->occupancy;
        }

        if (null !== $this->occupiedBy) {
            $res['occupiedBy'] = $this->occupiedBy;
        }

        if (null !== $this->runtimeInfo) {
            if (\is_array($this->runtimeInfo)) {
                $res['runtimeInfo'] = [];
                foreach ($this->runtimeInfo as $key1 => $value1) {
                    $res['runtimeInfo'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->type) {
            $res['type'] = $this->type;
        }

        if (null !== $this->updateTime) {
            $res['updateTime'] = $this->updateTime;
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
        if (isset($map['actions'])) {
            if (!empty($map['actions'])) {
                $model->actions = [];
                $n1 = 0;
                foreach ($map['actions'] as $item1) {
                    $model->actions[$n1] = GymAction::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['assets'])) {
            $model->assets = assets::fromMap($map['assets']);
        }

        if (isset($map['config'])) {
            if (!empty($map['config'])) {
                $model->config = [];
                foreach ($map['config'] as $key1 => $value1) {
                    $model->config[$key1] = $value1;
                }
            }
        }

        if (isset($map['createTime'])) {
            $model->createTime = $map['createTime'];
        }

        if (isset($map['description'])) {
            $model->description = $map['description'];
        }

        if (isset($map['desiredState'])) {
            $model->desiredState = $map['desiredState'];
        }

        if (isset($map['displayName'])) {
            $model->displayName = $map['displayName'];
        }

        if (isset($map['gymId'])) {
            $model->gymId = $map['gymId'];
        }

        if (isset($map['healthCode'])) {
            $model->healthCode = $map['healthCode'];
        }

        if (isset($map['lastSeenAt'])) {
            $model->lastSeenAt = $map['lastSeenAt'];
        }

        if (isset($map['maxConcurrency'])) {
            $model->maxConcurrency = $map['maxConcurrency'];
        }

        if (isset($map['occupancy'])) {
            $model->occupancy = $map['occupancy'];
        }

        if (isset($map['occupiedBy'])) {
            $model->occupiedBy = $map['occupiedBy'];
        }

        if (isset($map['runtimeInfo'])) {
            if (!empty($map['runtimeInfo'])) {
                $model->runtimeInfo = [];
                foreach ($map['runtimeInfo'] as $key1 => $value1) {
                    $model->runtimeInfo[$key1] = $value1;
                }
            }
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['type'])) {
            $model->type = $map['type'];
        }

        if (isset($map['updateTime'])) {
            $model->updateTime = $map['updateTime'];
        }

        return $model;
    }
}
