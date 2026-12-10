<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\GetManagedCollectorResponseBody\collector;

use AlibabaCloud\Dara\Model;

class lastChange extends Model
{
    /**
     * @var string
     */
    public $reason;

    /**
     * @var string
     */
    public $result;

    /**
     * @var int
     */
    public $revision;
    protected $_name = [
        'reason' => 'reason',
        'result' => 'result',
        'revision' => 'revision',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->reason) {
            $res['reason'] = $this->reason;
        }

        if (null !== $this->result) {
            $res['result'] = $this->result;
        }

        if (null !== $this->revision) {
            $res['revision'] = $this->revision;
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
        if (isset($map['reason'])) {
            $model->reason = $map['reason'];
        }

        if (isset($map['result'])) {
            $model->result = $map['result'];
        }

        if (isset($map['revision'])) {
            $model->revision = $map['revision'];
        }

        return $model;
    }
}
