<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\ListWorkspacesResponseBody\data\items\testNetwork\probeTargets;

use AlibabaCloud\Dara\Model;

class latestAttempt extends Model
{
    /**
     * @var string
     */
    public $code;

    /**
     * @var string
     */
    public $finishedAt;

    /**
     * @var bool
     */
    public $historical;

    /**
     * @var string
     */
    public $operationId;

    /**
     * @var string
     */
    public $startedAt;

    /**
     * @var string
     */
    public $status;
    protected $_name = [
        'code' => 'Code',
        'finishedAt' => 'FinishedAt',
        'historical' => 'Historical',
        'operationId' => 'OperationId',
        'startedAt' => 'StartedAt',
        'status' => 'Status',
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

        if (null !== $this->finishedAt) {
            $res['FinishedAt'] = $this->finishedAt;
        }

        if (null !== $this->historical) {
            $res['Historical'] = $this->historical;
        }

        if (null !== $this->operationId) {
            $res['OperationId'] = $this->operationId;
        }

        if (null !== $this->startedAt) {
            $res['StartedAt'] = $this->startedAt;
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
        if (isset($map['Code'])) {
            $model->code = $map['Code'];
        }

        if (isset($map['FinishedAt'])) {
            $model->finishedAt = $map['FinishedAt'];
        }

        if (isset($map['Historical'])) {
            $model->historical = $map['Historical'];
        }

        if (isset($map['OperationId'])) {
            $model->operationId = $map['OperationId'];
        }

        if (isset($map['StartedAt'])) {
            $model->startedAt = $map['StartedAt'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        return $model;
    }
}
