<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Workorder\V20181012\Models;

use AlibabaCloud\Dara\Model;

class GetAttachTempURLRequest extends Model
{
    /**
     * @var string
     */
    public $attachId;
    protected $_name = [
        'attachId' => 'AttachId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->attachId) {
            $res['AttachId'] = $this->attachId;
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
        if (isset($map['AttachId'])) {
            $model->attachId = $map['AttachId'];
        }

        return $model;
    }
}
