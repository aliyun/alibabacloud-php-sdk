<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Yike\V20260707\Models\GetAIAppJobResponseBody\AIAppJob;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetAIAppJobResponseBody\AIAppJob\nodeRuns\artifacts;

class nodeRuns extends Model
{
    /**
     * @var artifacts[]
     */
    public $artifacts;

    /**
     * @var mixed
     */
    public $childOutputs;

    /**
     * @var string
     */
    public $childStatus;

    /**
     * @var string
     */
    public $childTaskId;

    /**
     * @var string
     */
    public $errorMessage;

    /**
     * @var string
     */
    public $nodeId;

    /**
     * @var string
     */
    public $nodeType;

    /**
     * @var string
     */
    public $nodeVersionId;

    /**
     * @var mixed
     */
    public $outputs;

    /**
     * @var string
     */
    public $status;
    protected $_name = [
        'artifacts' => 'Artifacts',
        'childOutputs' => 'ChildOutputs',
        'childStatus' => 'ChildStatus',
        'childTaskId' => 'ChildTaskId',
        'errorMessage' => 'ErrorMessage',
        'nodeId' => 'NodeId',
        'nodeType' => 'NodeType',
        'nodeVersionId' => 'NodeVersionId',
        'outputs' => 'Outputs',
        'status' => 'Status',
    ];

    public function validate()
    {
        if (\is_array($this->artifacts)) {
            Model::validateArray($this->artifacts);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->artifacts) {
            if (\is_array($this->artifacts)) {
                $res['Artifacts'] = [];
                $n1 = 0;
                foreach ($this->artifacts as $item1) {
                    $res['Artifacts'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->childOutputs) {
            $res['ChildOutputs'] = $this->childOutputs;
        }

        if (null !== $this->childStatus) {
            $res['ChildStatus'] = $this->childStatus;
        }

        if (null !== $this->childTaskId) {
            $res['ChildTaskId'] = $this->childTaskId;
        }

        if (null !== $this->errorMessage) {
            $res['ErrorMessage'] = $this->errorMessage;
        }

        if (null !== $this->nodeId) {
            $res['NodeId'] = $this->nodeId;
        }

        if (null !== $this->nodeType) {
            $res['NodeType'] = $this->nodeType;
        }

        if (null !== $this->nodeVersionId) {
            $res['NodeVersionId'] = $this->nodeVersionId;
        }

        if (null !== $this->outputs) {
            $res['Outputs'] = $this->outputs;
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
        if (isset($map['Artifacts'])) {
            if (!empty($map['Artifacts'])) {
                $model->artifacts = [];
                $n1 = 0;
                foreach ($map['Artifacts'] as $item1) {
                    $model->artifacts[$n1] = artifacts::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['ChildOutputs'])) {
            $model->childOutputs = $map['ChildOutputs'];
        }

        if (isset($map['ChildStatus'])) {
            $model->childStatus = $map['ChildStatus'];
        }

        if (isset($map['ChildTaskId'])) {
            $model->childTaskId = $map['ChildTaskId'];
        }

        if (isset($map['ErrorMessage'])) {
            $model->errorMessage = $map['ErrorMessage'];
        }

        if (isset($map['NodeId'])) {
            $model->nodeId = $map['NodeId'];
        }

        if (isset($map['NodeType'])) {
            $model->nodeType = $map['NodeType'];
        }

        if (isset($map['NodeVersionId'])) {
            $model->nodeVersionId = $map['NodeVersionId'];
        }

        if (isset($map['Outputs'])) {
            $model->outputs = $map['Outputs'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        return $model;
    }
}
