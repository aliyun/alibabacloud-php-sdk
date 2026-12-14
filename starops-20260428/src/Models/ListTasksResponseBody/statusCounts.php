<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\STAROps\V20260428\Models\ListTasksResponseBody;

use AlibabaCloud\Dara\Model;

class statusCounts extends Model
{
    /**
     * @var int
     */
    public $cancelled;

    /**
     * @var int
     */
    public $completed;

    /**
     * @var int
     */
    public $failed;

    /**
     * @var int
     */
    public $ready;

    /**
     * @var int
     */
    public $running;

    /**
     * @var int
     */
    public $suspended;

    /**
     * @var int
     */
    public $timeout;
    protected $_name = [
        'cancelled' => 'cancelled',
        'completed' => 'completed',
        'failed' => 'failed',
        'ready' => 'ready',
        'running' => 'running',
        'suspended' => 'suspended',
        'timeout' => 'timeout',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->cancelled) {
            $res['cancelled'] = $this->cancelled;
        }

        if (null !== $this->completed) {
            $res['completed'] = $this->completed;
        }

        if (null !== $this->failed) {
            $res['failed'] = $this->failed;
        }

        if (null !== $this->ready) {
            $res['ready'] = $this->ready;
        }

        if (null !== $this->running) {
            $res['running'] = $this->running;
        }

        if (null !== $this->suspended) {
            $res['suspended'] = $this->suspended;
        }

        if (null !== $this->timeout) {
            $res['timeout'] = $this->timeout;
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
        if (isset($map['cancelled'])) {
            $model->cancelled = $map['cancelled'];
        }

        if (isset($map['completed'])) {
            $model->completed = $map['completed'];
        }

        if (isset($map['failed'])) {
            $model->failed = $map['failed'];
        }

        if (isset($map['ready'])) {
            $model->ready = $map['ready'];
        }

        if (isset($map['running'])) {
            $model->running = $map['running'];
        }

        if (isset($map['suspended'])) {
            $model->suspended = $map['suspended'];
        }

        if (isset($map['timeout'])) {
            $model->timeout = $map['timeout'];
        }

        return $model;
    }
}
