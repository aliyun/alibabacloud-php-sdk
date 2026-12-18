<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ada\V20260701\Models\GetDashboardExecutionResponseBody;

use AlibabaCloud\Dara\Model;

class error extends Model
{
    /**
     * @var string
     */
    public $code;

    /**
     * @var string
     */
    public $message;

    /**
     * @var bool
     */
    public $retryable;

    /**
     * @var string
     */
    public $upstreamCode;
    protected $_name = [
        'code' => 'Code',
        'message' => 'Message',
        'retryable' => 'Retryable',
        'upstreamCode' => 'UpstreamCode',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->code) {
            $res['Code'] = $this->code;
        }

        if (null !== $this->message) {
            $res['Message'] = $this->message;
        }

        if (null !== $this->retryable) {
            $res['Retryable'] = $this->retryable;
        }

        if (null !== $this->upstreamCode) {
            $res['UpstreamCode'] = $this->upstreamCode;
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
        if (isset($map['Code'])) {
            $model->code = $map['Code'];
        }

        if (isset($map['Message'])) {
            $model->message = $map['Message'];
        }

        if (isset($map['Retryable'])) {
            $model->retryable = $map['Retryable'];
        }

        if (isset($map['UpstreamCode'])) {
            $model->upstreamCode = $map['UpstreamCode'];
        }

        return $model;
    }
}
