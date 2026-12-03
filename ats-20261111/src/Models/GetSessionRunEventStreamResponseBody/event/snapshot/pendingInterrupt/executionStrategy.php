<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionRunEventStreamResponseBody\event\snapshot\pendingInterrupt;

use AlibabaCloud\Dara\Model;

class executionStrategy extends Model
{
    /**
     * @var int
     */
    public $caseConcurrency;

    /**
     * @var float
     */
    public $timeoutSeconds;
    protected $_name = [
        'caseConcurrency' => 'CaseConcurrency',
        'timeoutSeconds' => 'TimeoutSeconds',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->caseConcurrency) {
            $res['CaseConcurrency'] = $this->caseConcurrency;
        }

        if (null !== $this->timeoutSeconds) {
            $res['TimeoutSeconds'] = $this->timeoutSeconds;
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
        if (isset($map['CaseConcurrency'])) {
            $model->caseConcurrency = $map['CaseConcurrency'];
        }

        if (isset($map['TimeoutSeconds'])) {
            $model->timeoutSeconds = $map['TimeoutSeconds'];
        }

        return $model;
    }
}
