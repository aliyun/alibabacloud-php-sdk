<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\EhpcInstant\V20230701\Models\GetJobTemplateResponseBody\jobTemplateConfig\tasks;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\GetJobTemplateResponseBody\jobTemplateConfig\tasks\taskSpec\resource;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\GetJobTemplateResponseBody\jobTemplateConfig\tasks\taskSpec\retryPolicy;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\GetJobTemplateResponseBody\jobTemplateConfig\tasks\taskSpec\taskExecutor;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\GetJobTemplateResponseBody\jobTemplateConfig\tasks\taskSpec\volumeMount;

class taskSpec extends Model
{
    /**
     * @var string[]
     */
    public $datasetIds;

    /**
     * @var resource
     */
    public $resource;

    /**
     * @var retryPolicy
     */
    public $retryPolicy;

    /**
     * @var taskExecutor[]
     */
    public $taskExecutor;

    /**
     * @var volumeMount[]
     */
    public $volumeMount;
    protected $_name = [
        'datasetIds' => 'DatasetIds',
        'resource' => 'Resource',
        'retryPolicy' => 'RetryPolicy',
        'taskExecutor' => 'TaskExecutor',
        'volumeMount' => 'VolumeMount',
    ];

    public function validate()
    {
        if (\is_array($this->datasetIds)) {
            Model::validateArray($this->datasetIds);
        }
        if (null !== $this->resource) {
            $this->resource->validate();
        }
        if (null !== $this->retryPolicy) {
            $this->retryPolicy->validate();
        }
        if (\is_array($this->taskExecutor)) {
            Model::validateArray($this->taskExecutor);
        }
        if (\is_array($this->volumeMount)) {
            Model::validateArray($this->volumeMount);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->datasetIds) {
            if (\is_array($this->datasetIds)) {
                $res['DatasetIds'] = [];
                $n1 = 0;
                foreach ($this->datasetIds as $item1) {
                    $res['DatasetIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->resource) {
            $res['Resource'] = null !== $this->resource ? $this->resource->toArray($noStream) : $this->resource;
        }

        if (null !== $this->retryPolicy) {
            $res['RetryPolicy'] = null !== $this->retryPolicy ? $this->retryPolicy->toArray($noStream) : $this->retryPolicy;
        }

        if (null !== $this->taskExecutor) {
            if (\is_array($this->taskExecutor)) {
                $res['TaskExecutor'] = [];
                $n1 = 0;
                foreach ($this->taskExecutor as $item1) {
                    $res['TaskExecutor'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->volumeMount) {
            if (\is_array($this->volumeMount)) {
                $res['VolumeMount'] = [];
                $n1 = 0;
                foreach ($this->volumeMount as $item1) {
                    $res['VolumeMount'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['DatasetIds'])) {
            if (!empty($map['DatasetIds'])) {
                $model->datasetIds = [];
                $n1 = 0;
                foreach ($map['DatasetIds'] as $item1) {
                    $model->datasetIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Resource'])) {
            $model->resource = resource::fromMap($map['Resource']);
        }

        if (isset($map['RetryPolicy'])) {
            $model->retryPolicy = retryPolicy::fromMap($map['RetryPolicy']);
        }

        if (isset($map['TaskExecutor'])) {
            if (!empty($map['TaskExecutor'])) {
                $model->taskExecutor = [];
                $n1 = 0;
                foreach ($map['TaskExecutor'] as $item1) {
                    $model->taskExecutor[$n1] = taskExecutor::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['VolumeMount'])) {
            if (!empty($map['VolumeMount'])) {
                $model->volumeMount = [];
                $n1 = 0;
                foreach ($map['VolumeMount'] as $item1) {
                    $model->volumeMount[$n1] = volumeMount::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
