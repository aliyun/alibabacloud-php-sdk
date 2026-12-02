<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Paidlc\V20201203\Models;

use AlibabaCloud\Dara\Model;

class GetPodContextLogsRequest extends Model
{
    /**
     * @var int
     */
    public $backLines;

    /**
     * @var int
     */
    public $forwardLines;

    /**
     * @var string
     */
    public $id;

    /**
     * @var bool
     */
    public $ignoreTruncate;

    /**
     * @var string
     */
    public $token;
    protected $_name = [
        'backLines' => 'BackLines',
        'forwardLines' => 'ForwardLines',
        'id' => 'Id',
        'ignoreTruncate' => 'IgnoreTruncate',
        'token' => 'Token',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->backLines) {
            $res['BackLines'] = $this->backLines;
        }

        if (null !== $this->forwardLines) {
            $res['ForwardLines'] = $this->forwardLines;
        }

        if (null !== $this->id) {
            $res['Id'] = $this->id;
        }

        if (null !== $this->ignoreTruncate) {
            $res['IgnoreTruncate'] = $this->ignoreTruncate;
        }

        if (null !== $this->token) {
            $res['Token'] = $this->token;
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
        if (isset($map['BackLines'])) {
            $model->backLines = $map['BackLines'];
        }

        if (isset($map['ForwardLines'])) {
            $model->forwardLines = $map['ForwardLines'];
        }

        if (isset($map['Id'])) {
            $model->id = $map['Id'];
        }

        if (isset($map['IgnoreTruncate'])) {
            $model->ignoreTruncate = $map['IgnoreTruncate'];
        }

        if (isset($map['Token'])) {
            $model->token = $map['Token'];
        }

        return $model;
    }
}
