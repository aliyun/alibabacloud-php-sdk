<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models;

use AlibabaCloud\Dara\Model;

class GetChunkMediaUrlRequest extends Model
{
    /**
     * @var string
     */
    public $mediaToken;

    /**
     * @var string
     */
    public $mediaVariant;
    protected $_name = [
        'mediaToken' => 'mediaToken',
        'mediaVariant' => 'mediaVariant',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->mediaToken) {
            $res['mediaToken'] = $this->mediaToken;
        }

        if (null !== $this->mediaVariant) {
            $res['mediaVariant'] = $this->mediaVariant;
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
        if (isset($map['mediaToken'])) {
            $model->mediaToken = $map['mediaToken'];
        }

        if (isset($map['mediaVariant'])) {
            $model->mediaVariant = $map['mediaVariant'];
        }

        return $model;
    }
}
