<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentLoop\V20260520\Models;

use AlibabaCloud\Dara\Model;

class GetExperimentPlanResponseBody extends Model
{
    /**
     * @var mixed[]
     */
    public $config;

    /**
     * @var int
     */
    public $createdAt;

    /**
     * @var string
     */
    public $datasetId;

    /**
     * @var string
     */
    public $datasetVersion;

    /**
     * @var string
     */
    public $description;

    /**
     * @var Evaluator[]
     */
    public $evaluators;

    /**
     * @var string
     */
    public $experimentType;

    /**
     * @var ExperimentConfig[]
     */
    public $experiments;

    /**
     * @var mixed[]
     */
    public $input;

    /**
     * @var string
     */
    public $pipelineName;

    /**
     * @var string
     */
    public $planId;

    /**
     * @var string
     */
    public $planName;

    /**
     * @var string
     */
    public $querySql;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string[]
     */
    public $selectedItemIds;

    /**
     * @var string
     */
    public $status;

    /**
     * @var int
     */
    public $updatedAt;
    protected $_name = [
        'config' => 'config',
        'createdAt' => 'createdAt',
        'datasetId' => 'datasetId',
        'datasetVersion' => 'datasetVersion',
        'description' => 'description',
        'evaluators' => 'evaluators',
        'experimentType' => 'experimentType',
        'experiments' => 'experiments',
        'input' => 'input',
        'pipelineName' => 'pipelineName',
        'planId' => 'planId',
        'planName' => 'planName',
        'querySql' => 'querySql',
        'requestId' => 'requestId',
        'selectedItemIds' => 'selectedItemIds',
        'status' => 'status',
        'updatedAt' => 'updatedAt',
    ];

    public function validate()
    {
        if (\is_array($this->config)) {
            Model::validateArray($this->config);
        }
        if (\is_array($this->evaluators)) {
            Model::validateArray($this->evaluators);
        }
        if (\is_array($this->experiments)) {
            Model::validateArray($this->experiments);
        }
        if (\is_array($this->input)) {
            Model::validateArray($this->input);
        }
        if (\is_array($this->selectedItemIds)) {
            Model::validateArray($this->selectedItemIds);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->config) {
            if (\is_array($this->config)) {
                $res['config'] = [];
                foreach ($this->config as $key1 => $value1) {
                    $res['config'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->createdAt) {
            $res['createdAt'] = $this->createdAt;
        }

        if (null !== $this->datasetId) {
            $res['datasetId'] = $this->datasetId;
        }

        if (null !== $this->datasetVersion) {
            $res['datasetVersion'] = $this->datasetVersion;
        }

        if (null !== $this->description) {
            $res['description'] = $this->description;
        }

        if (null !== $this->evaluators) {
            if (\is_array($this->evaluators)) {
                $res['evaluators'] = [];
                $n1 = 0;
                foreach ($this->evaluators as $item1) {
                    $res['evaluators'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->experimentType) {
            $res['experimentType'] = $this->experimentType;
        }

        if (null !== $this->experiments) {
            if (\is_array($this->experiments)) {
                $res['experiments'] = [];
                $n1 = 0;
                foreach ($this->experiments as $item1) {
                    $res['experiments'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->input) {
            if (\is_array($this->input)) {
                $res['input'] = [];
                foreach ($this->input as $key1 => $value1) {
                    $res['input'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->pipelineName) {
            $res['pipelineName'] = $this->pipelineName;
        }

        if (null !== $this->planId) {
            $res['planId'] = $this->planId;
        }

        if (null !== $this->planName) {
            $res['planName'] = $this->planName;
        }

        if (null !== $this->querySql) {
            $res['querySql'] = $this->querySql;
        }

        if (null !== $this->requestId) {
            $res['requestId'] = $this->requestId;
        }

        if (null !== $this->selectedItemIds) {
            if (\is_array($this->selectedItemIds)) {
                $res['selectedItemIds'] = [];
                $n1 = 0;
                foreach ($this->selectedItemIds as $item1) {
                    $res['selectedItemIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->updatedAt) {
            $res['updatedAt'] = $this->updatedAt;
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
        if (isset($map['config'])) {
            if (!empty($map['config'])) {
                $model->config = [];
                foreach ($map['config'] as $key1 => $value1) {
                    $model->config[$key1] = $value1;
                }
            }
        }

        if (isset($map['createdAt'])) {
            $model->createdAt = $map['createdAt'];
        }

        if (isset($map['datasetId'])) {
            $model->datasetId = $map['datasetId'];
        }

        if (isset($map['datasetVersion'])) {
            $model->datasetVersion = $map['datasetVersion'];
        }

        if (isset($map['description'])) {
            $model->description = $map['description'];
        }

        if (isset($map['evaluators'])) {
            if (!empty($map['evaluators'])) {
                $model->evaluators = [];
                $n1 = 0;
                foreach ($map['evaluators'] as $item1) {
                    $model->evaluators[$n1] = Evaluator::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['experimentType'])) {
            $model->experimentType = $map['experimentType'];
        }

        if (isset($map['experiments'])) {
            if (!empty($map['experiments'])) {
                $model->experiments = [];
                $n1 = 0;
                foreach ($map['experiments'] as $item1) {
                    $model->experiments[$n1] = ExperimentConfig::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['input'])) {
            if (!empty($map['input'])) {
                $model->input = [];
                foreach ($map['input'] as $key1 => $value1) {
                    $model->input[$key1] = $value1;
                }
            }
        }

        if (isset($map['pipelineName'])) {
            $model->pipelineName = $map['pipelineName'];
        }

        if (isset($map['planId'])) {
            $model->planId = $map['planId'];
        }

        if (isset($map['planName'])) {
            $model->planName = $map['planName'];
        }

        if (isset($map['querySql'])) {
            $model->querySql = $map['querySql'];
        }

        if (isset($map['requestId'])) {
            $model->requestId = $map['requestId'];
        }

        if (isset($map['selectedItemIds'])) {
            if (!empty($map['selectedItemIds'])) {
                $model->selectedItemIds = [];
                $n1 = 0;
                foreach ($map['selectedItemIds'] as $item1) {
                    $model->selectedItemIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['updatedAt'])) {
            $model->updatedAt = $map['updatedAt'];
        }

        return $model;
    }
}
