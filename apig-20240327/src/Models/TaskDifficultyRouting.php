<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\APIG\V20240327\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\APIG\V20240327\Models\TaskDifficultyRouting\tierShares;

class TaskDifficultyRouting extends Model
{
    /**
     * @var tierShares
     */
    public $tierShares;
    protected $_name = [
        'tierShares' => 'tierShares',
    ];

    public function validate()
    {
        if (null !== $this->tierShares) {
            $this->tierShares->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->tierShares) {
            $res['tierShares'] = null !== $this->tierShares ? $this->tierShares->toArray($noStream) : $this->tierShares;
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
        if (isset($map['tierShares'])) {
            $model->tierShares = tierShares::fromMap($map['tierShares']);
        }

        return $model;
    }
}
