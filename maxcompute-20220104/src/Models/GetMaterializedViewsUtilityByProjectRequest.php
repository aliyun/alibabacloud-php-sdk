<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models;

use AlibabaCloud\Dara\Model;

class GetMaterializedViewsUtilityByProjectRequest extends Model
{
    /**
     * @var bool
     */
    public $sinceCreated;
    protected $_name = [
        'sinceCreated' => 'sinceCreated',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->sinceCreated) {
            $res['sinceCreated'] = $this->sinceCreated;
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
        if (isset($map['sinceCreated'])) {
            $model->sinceCreated = $map['sinceCreated'];
        }

        return $model;
    }
}
