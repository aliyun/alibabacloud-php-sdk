<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class SyncNotifyTargetFromV1Request extends Model
{
    /**
     * @var string
     */
    public $mergeStrategy;
    protected $_name = [
        'mergeStrategy' => 'mergeStrategy',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->mergeStrategy) {
            $res['mergeStrategy'] = $this->mergeStrategy;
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
        if (isset($map['mergeStrategy'])) {
            $model->mergeStrategy = $map['mergeStrategy'];
        }

        return $model;
    }
}
