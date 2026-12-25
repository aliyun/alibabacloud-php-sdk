<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20190101\Models;

use AlibabaCloud\Dara\Model;

class GetSyntheticFileUploadURLResponseBody extends Model
{
    /**
     * @var string
     */
    public $fileName;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string
     */
    public $uploadURL;
    protected $_name = [
        'fileName' => 'FileName',
        'requestId' => 'RequestId',
        'uploadURL' => 'UploadURL',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->fileName) {
            $res['FileName'] = $this->fileName;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->uploadURL) {
            $res['UploadURL'] = $this->uploadURL;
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
        if (isset($map['FileName'])) {
            $model->fileName = $map['FileName'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['UploadURL'])) {
            $model->uploadURL = $map['UploadURL'];
        }

        return $model;
    }
}
