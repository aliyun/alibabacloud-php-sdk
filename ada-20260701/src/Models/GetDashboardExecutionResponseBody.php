<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ada\V20260701\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Ada\V20260701\Models\GetDashboardExecutionResponseBody\error;

class GetDashboardExecutionResponseBody extends Model
{
    /**
     * @var string
     */
    public $autoPinStatus;

    /**
     * @var int
     */
    public $deadlineAt;

    /**
     * @var error
     */
    public $error;

    /**
     * @var string
     */
    public $executionId;

    /**
     * @var int
     */
    public $finishedAt;

    /**
     * @var int
     */
    public $gmtCreate;

    /**
     * @var string
     */
    public $queryId;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $version;
    protected $_name = [
        'autoPinStatus' => 'AutoPinStatus',
        'deadlineAt' => 'DeadlineAt',
        'error' => 'Error',
        'executionId' => 'ExecutionId',
        'finishedAt' => 'FinishedAt',
        'gmtCreate' => 'GmtCreate',
        'queryId' => 'QueryId',
        'requestId' => 'RequestId',
        'status' => 'Status',
        'version' => 'Version',
    ];

    public function validate()
    {
        if (null !== $this->error) {
            $this->error->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->autoPinStatus) {
            $res['AutoPinStatus'] = $this->autoPinStatus;
        }

        if (null !== $this->deadlineAt) {
            $res['DeadlineAt'] = $this->deadlineAt;
        }

        if (null !== $this->error) {
            $res['Error'] = null !== $this->error ? $this->error->toArray($noStream) : $this->error;
        }

        if (null !== $this->executionId) {
            $res['ExecutionId'] = $this->executionId;
        }

        if (null !== $this->finishedAt) {
            $res['FinishedAt'] = $this->finishedAt;
        }

        if (null !== $this->gmtCreate) {
            $res['GmtCreate'] = $this->gmtCreate;
        }

        if (null !== $this->queryId) {
            $res['QueryId'] = $this->queryId;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->version) {
            $res['Version'] = $this->version;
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
        if (isset($map['AutoPinStatus'])) {
            $model->autoPinStatus = $map['AutoPinStatus'];
        }

        if (isset($map['DeadlineAt'])) {
            $model->deadlineAt = $map['DeadlineAt'];
        }

        if (isset($map['Error'])) {
            $model->error = error::fromMap($map['Error']);
        }

        if (isset($map['ExecutionId'])) {
            $model->executionId = $map['ExecutionId'];
        }

        if (isset($map['FinishedAt'])) {
            $model->finishedAt = $map['FinishedAt'];
        }

        if (isset($map['GmtCreate'])) {
            $model->gmtCreate = $map['GmtCreate'];
        }

        if (isset($map['QueryId'])) {
            $model->queryId = $map['QueryId'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['Version'])) {
            $model->version = $map['Version'];
        }

        return $model;
    }
}
