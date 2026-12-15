<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sls\V20201230\Models;

use AlibabaCloud\Dara\Model;

class UpdateLogsResponseBody extends Model
{
    /**
     * @var int
     */
    public $affectedRows;
    protected $_name = [
        'affectedRows' => 'affectedRows',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->affectedRows) {
            $res['affectedRows'] = $this->affectedRows;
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
        if (isset($map['affectedRows'])) {
            $model->affectedRows = $map['affectedRows'];
        }

        return $model;
    }
}
