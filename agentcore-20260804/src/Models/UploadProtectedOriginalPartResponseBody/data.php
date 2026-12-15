<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models\UploadProtectedOriginalPartResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var string
     */
    public $fileSha256;

    /**
     * @var int
     */
    public $fileSize;

    /**
     * @var int
     */
    public $partCount;

    /**
     * @var int
     */
    public $partNumber;

    /**
     * @var string
     */
    public $partSha256;
    protected $_name = [
        'fileSha256' => 'fileSha256',
        'fileSize' => 'fileSize',
        'partCount' => 'partCount',
        'partNumber' => 'partNumber',
        'partSha256' => 'partSha256',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->fileSha256) {
            $res['fileSha256'] = $this->fileSha256;
        }

        if (null !== $this->fileSize) {
            $res['fileSize'] = $this->fileSize;
        }

        if (null !== $this->partCount) {
            $res['partCount'] = $this->partCount;
        }

        if (null !== $this->partNumber) {
            $res['partNumber'] = $this->partNumber;
        }

        if (null !== $this->partSha256) {
            $res['partSha256'] = $this->partSha256;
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
        if (isset($map['fileSha256'])) {
            $model->fileSha256 = $map['fileSha256'];
        }

        if (isset($map['fileSize'])) {
            $model->fileSize = $map['fileSize'];
        }

        if (isset($map['partCount'])) {
            $model->partCount = $map['partCount'];
        }

        if (isset($map['partNumber'])) {
            $model->partNumber = $map['partNumber'];
        }

        if (isset($map['partSha256'])) {
            $model->partSha256 = $map['partSha256'];
        }

        return $model;
    }
}
