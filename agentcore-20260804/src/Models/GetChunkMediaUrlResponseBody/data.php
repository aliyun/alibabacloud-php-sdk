<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models\GetChunkMediaUrlResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var string
     */
    public $contentType;

    /**
     * @var string
     */
    public $expiresAt;

    /**
     * @var string
     */
    public $mediaUrl;
    protected $_name = [
        'contentType' => 'contentType',
        'expiresAt' => 'expiresAt',
        'mediaUrl' => 'mediaUrl',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->contentType) {
            $res['contentType'] = $this->contentType;
        }

        if (null !== $this->expiresAt) {
            $res['expiresAt'] = $this->expiresAt;
        }

        if (null !== $this->mediaUrl) {
            $res['mediaUrl'] = $this->mediaUrl;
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
        if (isset($map['contentType'])) {
            $model->contentType = $map['contentType'];
        }

        if (isset($map['expiresAt'])) {
            $model->expiresAt = $map['expiresAt'];
        }

        if (isset($map['mediaUrl'])) {
            $model->mediaUrl = $map['mediaUrl'];
        }

        return $model;
    }
}
