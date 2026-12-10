<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class GetManagedCollectorRequest extends Model
{
    /**
     * @var bool
     */
    public $includeConfig;
    protected $_name = [
        'includeConfig' => 'includeConfig',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->includeConfig) {
            $res['includeConfig'] = $this->includeConfig;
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
        if (isset($map['includeConfig'])) {
            $model->includeConfig = $map['includeConfig'];
        }

        return $model;
    }
}
