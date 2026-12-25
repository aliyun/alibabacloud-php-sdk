<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20190101\Models;

use AlibabaCloud\Dara\Model;

class DeleteUserCloudAccessRequest extends Model
{
    /**
     * @var string
     */
    public $cloudAccessId;
    protected $_name = [
        'cloudAccessId' => 'CloudAccessId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->cloudAccessId) {
            $res['CloudAccessId'] = $this->cloudAccessId;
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
        if (isset($map['CloudAccessId'])) {
            $model->cloudAccessId = $map['CloudAccessId'];
        }

        return $model;
    }
}
