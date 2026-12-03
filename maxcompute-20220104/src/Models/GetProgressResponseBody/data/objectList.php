<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetProgressResponseBody\data;

use AlibabaCloud\Dara\Model;

class objectList extends Model
{
    /**
     * @var int
     */
    public $partitionDone;

    /**
     * @var int
     */
    public $partitionTodo;

    /**
     * @var int
     */
    public $sizeDone;

    /**
     * @var int
     */
    public $sizeTodo;

    /**
     * @var int
     */
    public $sourceId;

    /**
     * @var string
     */
    public $sourceName;

    /**
     * @var int
     */
    public $taskDoing;

    /**
     * @var int
     */
    public $taskDone;

    /**
     * @var int
     */
    public $taskTodo;
    protected $_name = [
        'partitionDone' => 'partitionDone',
        'partitionTodo' => 'partitionTodo',
        'sizeDone' => 'sizeDone',
        'sizeTodo' => 'sizeTodo',
        'sourceId' => 'sourceId',
        'sourceName' => 'sourceName',
        'taskDoing' => 'taskDoing',
        'taskDone' => 'taskDone',
        'taskTodo' => 'taskTodo',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->partitionDone) {
            $res['partitionDone'] = $this->partitionDone;
        }

        if (null !== $this->partitionTodo) {
            $res['partitionTodo'] = $this->partitionTodo;
        }

        if (null !== $this->sizeDone) {
            $res['sizeDone'] = $this->sizeDone;
        }

        if (null !== $this->sizeTodo) {
            $res['sizeTodo'] = $this->sizeTodo;
        }

        if (null !== $this->sourceId) {
            $res['sourceId'] = $this->sourceId;
        }

        if (null !== $this->sourceName) {
            $res['sourceName'] = $this->sourceName;
        }

        if (null !== $this->taskDoing) {
            $res['taskDoing'] = $this->taskDoing;
        }

        if (null !== $this->taskDone) {
            $res['taskDone'] = $this->taskDone;
        }

        if (null !== $this->taskTodo) {
            $res['taskTodo'] = $this->taskTodo;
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
        if (isset($map['partitionDone'])) {
            $model->partitionDone = $map['partitionDone'];
        }

        if (isset($map['partitionTodo'])) {
            $model->partitionTodo = $map['partitionTodo'];
        }

        if (isset($map['sizeDone'])) {
            $model->sizeDone = $map['sizeDone'];
        }

        if (isset($map['sizeTodo'])) {
            $model->sizeTodo = $map['sizeTodo'];
        }

        if (isset($map['sourceId'])) {
            $model->sourceId = $map['sourceId'];
        }

        if (isset($map['sourceName'])) {
            $model->sourceName = $map['sourceName'];
        }

        if (isset($map['taskDoing'])) {
            $model->taskDoing = $map['taskDoing'];
        }

        if (isset($map['taskDone'])) {
            $model->taskDone = $map['taskDone'];
        }

        if (isset($map['taskTodo'])) {
            $model->taskTodo = $map['taskTodo'];
        }

        return $model;
    }
}
