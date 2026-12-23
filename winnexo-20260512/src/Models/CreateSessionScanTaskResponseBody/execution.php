<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models\CreateSessionScanTaskResponseBody;

use AlibabaCloud\Dara\Model;

class execution extends Model
{
    /**
     * @var string
     */
    public $dispatchStatus;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $taskKey;
    protected $_name = [
        'dispatchStatus' => 'dispatchStatus',
        'status' => 'status',
        'taskKey' => 'taskKey',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->dispatchStatus) {
            $res['dispatchStatus'] = $this->dispatchStatus;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->taskKey) {
            $res['taskKey'] = $this->taskKey;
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
        if (isset($map['dispatchStatus'])) {
            $model->dispatchStatus = $map['dispatchStatus'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['taskKey'])) {
            $model->taskKey = $map['taskKey'];
        }

        return $model;
    }
}
