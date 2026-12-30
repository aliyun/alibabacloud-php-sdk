<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Adb\V20211201\Models;

use AlibabaCloud\Dara\Model;

class GetOperatorTaskRequest extends Model
{
    /**
     * @var string
     */
    public $DBClusterId;

    /**
     * @var bool
     */
    public $includeData;

    /**
     * @var string
     */
    public $itemIds;

    /**
     * @var string
     */
    public $taskId;
    protected $_name = [
        'DBClusterId' => 'DBClusterId',
        'includeData' => 'IncludeData',
        'itemIds' => 'ItemIds',
        'taskId' => 'TaskId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->DBClusterId) {
            $res['DBClusterId'] = $this->DBClusterId;
        }

        if (null !== $this->includeData) {
            $res['IncludeData'] = $this->includeData;
        }

        if (null !== $this->itemIds) {
            $res['ItemIds'] = $this->itemIds;
        }

        if (null !== $this->taskId) {
            $res['TaskId'] = $this->taskId;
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
        if (isset($map['DBClusterId'])) {
            $model->DBClusterId = $map['DBClusterId'];
        }

        if (isset($map['IncludeData'])) {
            $model->includeData = $map['IncludeData'];
        }

        if (isset($map['ItemIds'])) {
            $model->itemIds = $map['ItemIds'];
        }

        if (isset($map['TaskId'])) {
            $model->taskId = $map['TaskId'];
        }

        return $model;
    }
}
