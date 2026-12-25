<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class EnqueueCustomEventRequest extends Model
{
    /**
     * @var string
     */
    public $body;

    /**
     * @var bool
     */
    public $debug;

    /**
     * @var string
     */
    public $sign;

    /**
     * @var string
     */
    public $timestamp;
    protected $_name = [
        'body' => 'body',
        'debug' => 'debug',
        'sign' => 'sign',
        'timestamp' => 'timestamp',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->body) {
            $res['body'] = $this->body;
        }

        if (null !== $this->debug) {
            $res['debug'] = $this->debug;
        }

        if (null !== $this->sign) {
            $res['sign'] = $this->sign;
        }

        if (null !== $this->timestamp) {
            $res['timestamp'] = $this->timestamp;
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
        if (isset($map['body'])) {
            $model->body = $map['body'];
        }

        if (isset($map['debug'])) {
            $model->debug = $map['debug'];
        }

        if (isset($map['sign'])) {
            $model->sign = $map['sign'];
        }

        if (isset($map['timestamp'])) {
            $model->timestamp = $map['timestamp'];
        }

        return $model;
    }
}
