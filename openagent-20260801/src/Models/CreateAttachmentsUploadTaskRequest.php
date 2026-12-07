<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\OpenAgent\V20260801\Models;

use AlibabaCloud\Dara\Model;

class CreateAttachmentsUploadTaskRequest extends Model
{
    /**
     * @var string
     */
    public $fileExtension;

    /**
     * @var string
     */
    public $sourceName;
    protected $_name = [
        'fileExtension' => 'fileExtension',
        'sourceName' => 'sourceName',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->fileExtension) {
            $res['fileExtension'] = $this->fileExtension;
        }

        if (null !== $this->sourceName) {
            $res['sourceName'] = $this->sourceName;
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
        if (isset($map['fileExtension'])) {
            $model->fileExtension = $map['fileExtension'];
        }

        if (isset($map['sourceName'])) {
            $model->sourceName = $map['sourceName'];
        }

        return $model;
    }
}
