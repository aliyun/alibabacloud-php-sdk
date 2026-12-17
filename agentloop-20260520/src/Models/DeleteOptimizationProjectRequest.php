<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentLoop\V20260520\Models;

use AlibabaCloud\Dara\Model;

class DeleteOptimizationProjectRequest extends Model
{
    /**
     * @var bool
     */
    public $retainData;
    protected $_name = [
        'retainData' => 'retainData',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->retainData) {
            $res['retainData'] = $this->retainData;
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
        if (isset($map['retainData'])) {
            $model->retainData = $map['retainData'];
        }

        return $model;
    }
}
