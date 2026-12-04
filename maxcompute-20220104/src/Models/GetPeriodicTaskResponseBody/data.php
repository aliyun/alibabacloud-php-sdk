<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetPeriodicTaskResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var string
     */
    public $condition;

    /**
     * @var int
     */
    public $createdTime;

    /**
     * @var int
     */
    public $executeCnt;

    /**
     * @var string
     */
    public $id;

    /**
     * @var int
     */
    public $lastExecuteTime;

    /**
     * @var int
     */
    public $lastModifiedTime;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $owner;

    /**
     * @var string
     */
    public $query;

    /**
     * @var string
     */
    public $scheduleText;

    /**
     * @var string
     */
    public $status;
    protected $_name = [
        'condition' => 'condition',
        'createdTime' => 'createdTime',
        'executeCnt' => 'executeCnt',
        'id' => 'id',
        'lastExecuteTime' => 'lastExecuteTime',
        'lastModifiedTime' => 'lastModifiedTime',
        'name' => 'name',
        'owner' => 'owner',
        'query' => 'query',
        'scheduleText' => 'scheduleText',
        'status' => 'status',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->condition) {
            $res['condition'] = $this->condition;
        }

        if (null !== $this->createdTime) {
            $res['createdTime'] = $this->createdTime;
        }

        if (null !== $this->executeCnt) {
            $res['executeCnt'] = $this->executeCnt;
        }

        if (null !== $this->id) {
            $res['id'] = $this->id;
        }

        if (null !== $this->lastExecuteTime) {
            $res['lastExecuteTime'] = $this->lastExecuteTime;
        }

        if (null !== $this->lastModifiedTime) {
            $res['lastModifiedTime'] = $this->lastModifiedTime;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->owner) {
            $res['owner'] = $this->owner;
        }

        if (null !== $this->query) {
            $res['query'] = $this->query;
        }

        if (null !== $this->scheduleText) {
            $res['scheduleText'] = $this->scheduleText;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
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
        if (isset($map['condition'])) {
            $model->condition = $map['condition'];
        }

        if (isset($map['createdTime'])) {
            $model->createdTime = $map['createdTime'];
        }

        if (isset($map['executeCnt'])) {
            $model->executeCnt = $map['executeCnt'];
        }

        if (isset($map['id'])) {
            $model->id = $map['id'];
        }

        if (isset($map['lastExecuteTime'])) {
            $model->lastExecuteTime = $map['lastExecuteTime'];
        }

        if (isset($map['lastModifiedTime'])) {
            $model->lastModifiedTime = $map['lastModifiedTime'];
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['owner'])) {
            $model->owner = $map['owner'];
        }

        if (isset($map['query'])) {
            $model->query = $map['query'];
        }

        if (isset($map['scheduleText'])) {
            $model->scheduleText = $map['scheduleText'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        return $model;
    }
}
