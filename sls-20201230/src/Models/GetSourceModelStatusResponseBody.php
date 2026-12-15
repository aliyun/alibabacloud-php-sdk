<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sls\V20201230\Models;

use AlibabaCloud\Dara\Model;

class GetSourceModelStatusResponseBody extends Model
{
    /**
     * @var int
     */
    public $elementCount;

    /**
     * @var string
     */
    public $taskState;
    protected $_name = [
        'elementCount' => 'elementCount',
        'taskState' => 'taskState',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->elementCount) {
            $res['elementCount'] = $this->elementCount;
        }

        if (null !== $this->taskState) {
            $res['taskState'] = $this->taskState;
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
        if (isset($map['elementCount'])) {
            $model->elementCount = $map['elementCount'];
        }

        if (isset($map['taskState'])) {
            $model->taskState = $map['taskState'];
        }

        return $model;
    }
}
