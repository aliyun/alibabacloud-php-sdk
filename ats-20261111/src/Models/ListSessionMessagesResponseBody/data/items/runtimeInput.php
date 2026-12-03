<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\ListSessionMessagesResponseBody\data\items;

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
        'inputId' => 'InputId',
        'ordinal' => 'Ordinal',
        'reply' => 'Reply',
        'status' => 'Status',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->inputId) {
            $res['InputId'] = $this->inputId;
        }

        if (null !== $this->ordinal) {
            $res['Ordinal'] = $this->ordinal;
        }

        if (null !== $this->reply) {
            $res['Reply'] = $this->reply;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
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
        if (isset($map['InputId'])) {
            $model->inputId = $map['InputId'];
        }

        if (isset($map['Ordinal'])) {
            $model->ordinal = $map['Ordinal'];
        }

        if (isset($map['Reply'])) {
            $model->reply = $map['Reply'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        return $model;
    }
}
