<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ververica\V20220718\Models;

use AlibabaCloud\Dara\Model;

class PushGitAsyncRequest extends Model
{
    /**
     * @var string
     */
    public $commitMessage;
    protected $_name = [
        'commitMessage' => 'commitMessage',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->commitMessage) {
            $res['commitMessage'] = $this->commitMessage;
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
        if (isset($map['commitMessage'])) {
            $model->commitMessage = $map['commitMessage'];
        }

        return $model;
    }
}
