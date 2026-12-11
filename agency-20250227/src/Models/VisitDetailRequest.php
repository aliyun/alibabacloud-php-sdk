<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Agency\V20250227\Models;

use AlibabaCloud\Dara\Model;

class VisitDetailRequest extends Model
{
    /**
     * @var int
     */
    public $visitId;
    protected $_name = [
        'visitId' => 'VisitId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->visitId) {
            $res['VisitId'] = $this->visitId;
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
        if (isset($map['VisitId'])) {
            $model->visitId = $map['VisitId'];
        }

        return $model;
    }
}
