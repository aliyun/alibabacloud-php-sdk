<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Aiad\V20261022\Models;

use AlibabaCloud\Dara\Model;

class ConfirmUploadRequest extends Model
{
    /**
     * @var string
     */
    public $uploadRecordId;
    protected $_name = [
        'uploadRecordId' => 'UploadRecordId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->uploadRecordId) {
            $res['UploadRecordId'] = $this->uploadRecordId;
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
        if (isset($map['UploadRecordId'])) {
            $model->uploadRecordId = $map['UploadRecordId'];
        }

        return $model;
    }
}
