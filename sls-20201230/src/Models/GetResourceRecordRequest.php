<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sls\V20201230\Models;

use AlibabaCloud\Dara\Model;

class GetResourceRecordRequest extends Model
{
    /**
     * @var bool
     */
    public $includeSystemRecords;
    protected $_name = [
        'includeSystemRecords' => 'includeSystemRecords',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->includeSystemRecords) {
            $res['includeSystemRecords'] = $this->includeSystemRecords;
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
        if (isset($map['includeSystemRecords'])) {
            $model->includeSystemRecords = $map['includeSystemRecords'];
        }

        return $model;
    }
}
