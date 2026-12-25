<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Csas\V20230120\Models;

use AlibabaCloud\Dara\Model;

class DownloadControlFileType extends Model
{
    /**
     * @var string
     */
    public $category;

    /**
     * @var string
     */
    public $fileId;

    /**
     * @var string
     */
    public $format;
    protected $_name = [
        'category' => 'Category',
        'fileId' => 'FileId',
        'format' => 'Format',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->category) {
            $res['Category'] = $this->category;
        }

        if (null !== $this->fileId) {
            $res['FileId'] = $this->fileId;
        }

        if (null !== $this->format) {
            $res['Format'] = $this->format;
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
        if (isset($map['Category'])) {
            $model->category = $map['Category'];
        }

        if (isset($map['FileId'])) {
            $model->fileId = $map['FileId'];
        }

        if (isset($map['Format'])) {
            $model->format = $map['Format'];
        }

        return $model;
    }
}
