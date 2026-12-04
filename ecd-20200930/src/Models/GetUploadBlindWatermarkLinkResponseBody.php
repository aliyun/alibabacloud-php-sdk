<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ecd\V20200930\Models;

use AlibabaCloud\Dara\Model;

class GetUploadBlindWatermarkLinkResponseBody extends Model
{
    /**
     * @var string
     */
    public $ossSignedUrl;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'ossSignedUrl' => 'OssSignedUrl',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->ossSignedUrl) {
            $res['OssSignedUrl'] = $this->ossSignedUrl;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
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
        if (isset($map['OssSignedUrl'])) {
            $model->ossSignedUrl = $map['OssSignedUrl'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        return $model;
    }
}
