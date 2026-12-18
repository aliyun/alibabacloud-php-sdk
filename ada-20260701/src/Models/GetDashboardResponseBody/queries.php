<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ada\V20260701\Models\GetDashboardResponseBody;

use AlibabaCloud\Dara\Model;

class queries extends Model
{
    /**
     * @var string
     */
    public $connectorId;

    /**
     * @var int
     */
    public $dataUpdateTime;

    /**
     * @var string
     */
    public $dialect;

    /**
     * @var string
     */
    public $executionConfig;

    /**
     * @var mixed
     */
    public $filterBindings;

    /**
     * @var mixed
     */
    public $outputContract;

    /**
     * @var string
     */
    public $pinnedExecutionId;

    /**
     * @var int
     */
    public $pinnedFinishedAt;

    /**
     * @var string
     */
    public $queryId;

    /**
     * @var string
     */
    public $sql;
    protected $_name = [
        'connectorId' => 'ConnectorId',
        'dataUpdateTime' => 'DataUpdateTime',
        'dialect' => 'Dialect',
        'executionConfig' => 'ExecutionConfig',
        'filterBindings' => 'FilterBindings',
        'outputContract' => 'OutputContract',
        'pinnedExecutionId' => 'PinnedExecutionId',
        'pinnedFinishedAt' => 'PinnedFinishedAt',
        'queryId' => 'QueryId',
        'sql' => 'Sql',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->connectorId) {
            $res['ConnectorId'] = $this->connectorId;
        }

        if (null !== $this->dataUpdateTime) {
            $res['DataUpdateTime'] = $this->dataUpdateTime;
        }

        if (null !== $this->dialect) {
            $res['Dialect'] = $this->dialect;
        }

        if (null !== $this->executionConfig) {
            $res['ExecutionConfig'] = $this->executionConfig;
        }

        if (null !== $this->filterBindings) {
            $res['FilterBindings'] = $this->filterBindings;
        }

        if (null !== $this->outputContract) {
            $res['OutputContract'] = $this->outputContract;
        }

        if (null !== $this->pinnedExecutionId) {
            $res['PinnedExecutionId'] = $this->pinnedExecutionId;
        }

        if (null !== $this->pinnedFinishedAt) {
            $res['PinnedFinishedAt'] = $this->pinnedFinishedAt;
        }

        if (null !== $this->queryId) {
            $res['QueryId'] = $this->queryId;
        }

        if (null !== $this->sql) {
            $res['Sql'] = $this->sql;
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
        if (isset($map['ConnectorId'])) {
            $model->connectorId = $map['ConnectorId'];
        }

        if (isset($map['DataUpdateTime'])) {
            $model->dataUpdateTime = $map['DataUpdateTime'];
        }

        if (isset($map['Dialect'])) {
            $model->dialect = $map['Dialect'];
        }

        if (isset($map['ExecutionConfig'])) {
            $model->executionConfig = $map['ExecutionConfig'];
        }

        if (isset($map['FilterBindings'])) {
            $model->filterBindings = $map['FilterBindings'];
        }

        if (isset($map['OutputContract'])) {
            $model->outputContract = $map['OutputContract'];
        }

        if (isset($map['PinnedExecutionId'])) {
            $model->pinnedExecutionId = $map['PinnedExecutionId'];
        }

        if (isset($map['PinnedFinishedAt'])) {
            $model->pinnedFinishedAt = $map['PinnedFinishedAt'];
        }

        if (isset($map['QueryId'])) {
            $model->queryId = $map['QueryId'];
        }

        if (isset($map['Sql'])) {
            $model->sql = $map['Sql'];
        }

        return $model;
    }
}
