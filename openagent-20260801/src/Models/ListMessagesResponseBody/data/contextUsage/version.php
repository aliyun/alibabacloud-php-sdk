<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\OpenAgent\V20260801\Models\ListMessagesResponseBody\data\contextUsage;

use AlibabaCloud\Dara\Model;

class version extends Model
{
    /**
     * @var int
     */
    public $observation;

    /**
     * @var int
     */
    public $run;
    protected $_name = [
        'observation' => 'observation',
        'run' => 'run',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->observation) {
            $res['observation'] = $this->observation;
        }

        if (null !== $this->run) {
            $res['run'] = $this->run;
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
        if (isset($map['observation'])) {
            $model->observation = $map['observation'];
        }

        if (isset($map['run'])) {
            $model->run = $map['run'];
        }

        return $model;
    }
}
