<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Agency\V20250227\Models;

use AlibabaCloud\Dara\Model;

class LeadsProcessRecordsRequest extends Model
{
    /**
     * @var int
     */
    public $leadsId;
    protected $_name = [
        'leadsId' => 'LeadsId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->leadsId) {
            $res['LeadsId'] = $this->leadsId;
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
        if (isset($map['LeadsId'])) {
            $model->leadsId = $map['LeadsId'];
        }

        return $model;
    }
}
