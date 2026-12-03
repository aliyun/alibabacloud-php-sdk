<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionRunEventStreamResponseBody\event\messages\metadata;

use AlibabaCloud\Dara\Model;

class runtimeInput extends Model
{
    /**
     * @var string
     */
    public $inputId;

    /**
     * @var int
     */
    public $ordinal;

    /**
     * @var string
     */
    public $reply;

    /**
     * @var string
     */
    public $status;
    protected $_name = [
        'inputId' => 'inputId',
        'ordinal' => 'ordinal',
        'reply' => 'reply',
        'status' => 'status',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->inputId) {
            $res['inputId'] = $this->inputId;
        }

        if (null !== $this->ordinal) {
            $res['ordinal'] = $this->ordinal;
        }

        if (null !== $this->reply) {
            $res['reply'] = $this->reply;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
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
        if (isset($map['inputId'])) {
            $model->inputId = $map['inputId'];
        }

        if (isset($map['ordinal'])) {
            $model->ordinal = $map['ordinal'];
        }

        if (isset($map['reply'])) {
            $model->reply = $map['reply'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        return $model;
    }
}
