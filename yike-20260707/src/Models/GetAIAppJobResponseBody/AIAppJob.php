<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Yike\V20260707\Models\GetAIAppJobResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetAIAppJobResponseBody\AIAppJob\nodeRuns;

class AIAppJob extends Model
{
    /**
     * @var string
     */
    public $createTime;

    /**
     * @var string
     */
    public $executionScope;

    /**
     * @var string
     */
    public $finishTime;

    /**
     * @var string
     */
    public $jobId;

    /**
     * @var string
     */
    public $nodeResults;

    /**
     * @var nodeRuns[]
     */
    public $nodeRuns;

    /**
     * @var string
     */
    public $outputs;

    /**
     * @var string
     */
    public $runId;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $usage;

    /**
     * @var string
     */
    public $userData;

    /**
     * @var string
     */
    public $version;
    protected $_name = [
        'createTime' => 'CreateTime',
        'executionScope' => 'ExecutionScope',
        'finishTime' => 'FinishTime',
        'jobId' => 'JobId',
        'nodeResults' => 'NodeResults',
        'nodeRuns' => 'NodeRuns',
        'outputs' => 'Outputs',
        'runId' => 'RunId',
        'status' => 'Status',
        'usage' => 'Usage',
        'userData' => 'UserData',
        'version' => 'Version',
    ];

    public function validate()
    {
        if (\is_array($this->nodeRuns)) {
            Model::validateArray($this->nodeRuns);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->createTime) {
            $res['CreateTime'] = $this->createTime;
        }

        if (null !== $this->executionScope) {
            $res['ExecutionScope'] = $this->executionScope;
        }

        if (null !== $this->finishTime) {
            $res['FinishTime'] = $this->finishTime;
        }

        if (null !== $this->jobId) {
            $res['JobId'] = $this->jobId;
        }

        if (null !== $this->nodeResults) {
            $res['NodeResults'] = $this->nodeResults;
        }

        if (null !== $this->nodeRuns) {
            if (\is_array($this->nodeRuns)) {
                $res['NodeRuns'] = [];
                $n1 = 0;
                foreach ($this->nodeRuns as $item1) {
                    $res['NodeRuns'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->outputs) {
            $res['Outputs'] = $this->outputs;
        }

        if (null !== $this->runId) {
            $res['RunId'] = $this->runId;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->usage) {
            $res['Usage'] = $this->usage;
        }

        if (null !== $this->userData) {
            $res['UserData'] = $this->userData;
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
        if (isset($map['CreateTime'])) {
            $model->createTime = $map['CreateTime'];
        }

        if (isset($map['ExecutionScope'])) {
            $model->executionScope = $map['ExecutionScope'];
        }

        if (isset($map['FinishTime'])) {
            $model->finishTime = $map['FinishTime'];
        }

        if (isset($map['JobId'])) {
            $model->jobId = $map['JobId'];
        }

        if (isset($map['NodeResults'])) {
            $model->nodeResults = $map['NodeResults'];
        }

        if (isset($map['NodeRuns'])) {
            if (!empty($map['NodeRuns'])) {
                $model->nodeRuns = [];
                $n1 = 0;
                foreach ($map['NodeRuns'] as $item1) {
                    $model->nodeRuns[$n1] = nodeRuns::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Outputs'])) {
            $model->outputs = $map['Outputs'];
        }

        if (isset($map['RunId'])) {
            $model->runId = $map['RunId'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['Usage'])) {
            $model->usage = $map['Usage'];
        }

        if (isset($map['UserData'])) {
            $model->userData = $map['UserData'];
        }

        if (isset($map['Version'])) {
            $model->version = $map['Version'];
        }

        return $model;
    }
}
