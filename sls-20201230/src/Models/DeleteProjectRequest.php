<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sls\V20201230\Models;

use AlibabaCloud\Dara\Model;

class DeleteProjectRequest extends Model
{
    /**
     * @var bool
     */
    public $forceDelete;

    /**
     * @var bool
     */
    public $moveToRecycleBin;
    protected $_name = [
        'forceDelete' => 'forceDelete',
        'moveToRecycleBin' => 'moveToRecycleBin',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->forceDelete) {
            $res['forceDelete'] = $this->forceDelete;
        }

        if (null !== $this->moveToRecycleBin) {
            $res['moveToRecycleBin'] = $this->moveToRecycleBin;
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
        if (isset($map['forceDelete'])) {
            $model->forceDelete = $map['forceDelete'];
        }

        if (isset($map['moveToRecycleBin'])) {
            $model->moveToRecycleBin = $map['moveToRecycleBin'];
        }

        return $model;
    }
}
