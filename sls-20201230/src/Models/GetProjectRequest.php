<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sls\V20201230\Models;

use AlibabaCloud\Dara\Model;

class GetProjectRequest extends Model
{
    /**
     * @var bool
     */
    public $crossRegion;
    protected $_name = [
        'crossRegion' => 'crossRegion',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->crossRegion) {
            $res['crossRegion'] = $this->crossRegion;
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
        if (isset($map['crossRegion'])) {
            $model->crossRegion = $map['crossRegion'];
        }

        return $model;
    }
}
