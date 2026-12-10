<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Polardb\V20170801\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Polardb\V20170801\Models\ModifyAIDBClusterModelResponseBody\headDiffs;
use AlibabaCloud\SDK\Polardb\V20170801\Models\ModifyAIDBClusterModelResponseBody\workerDiffs;

class ModifyAIDBClusterModelResponseBody extends Model
{
    /**
     * @var bool
     */
    public $dryRun;

    /**
     * @var string[]
     */
    public $environmentVariableRemovals;

    /**
     * @var string[]
     */
    public $environmentVariableUpserts;

    /**
     * @var headDiffs[]
     */
    public $headDiffs;

    /**
     * @var string
     */
    public $modelType;

    /**
     * @var bool
     */
    public $preserveHeadPod;

    /**
     * @var string[]
     */
    public $previewSummary;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var bool
     */
    public $servedModelNameChanged;

    /**
     * @var string
     */
    public $targetModelName;

    /**
     * @var string
     */
    public $targetOssPath;

    /**
     * @var int
     */
    public $taskId;

    /**
     * @var int
     */
    public $totalBatches;

    /**
     * @var int
     */
    public $totalMsds;

    /**
     * @var string
     */
    public $updateStrategy;

    /**
     * @var string[]
     */
    public $warnings;

    /**
     * @var workerDiffs[]
     */
    public $workerDiffs;
    protected $_name = [
        'dryRun' => 'DryRun',
        'environmentVariableRemovals' => 'EnvironmentVariableRemovals',
        'environmentVariableUpserts' => 'EnvironmentVariableUpserts',
        'headDiffs' => 'HeadDiffs',
        'modelType' => 'ModelType',
        'preserveHeadPod' => 'PreserveHeadPod',
        'previewSummary' => 'PreviewSummary',
        'requestId' => 'RequestId',
        'servedModelNameChanged' => 'ServedModelNameChanged',
        'targetModelName' => 'TargetModelName',
        'targetOssPath' => 'TargetOssPath',
        'taskId' => 'TaskId',
        'totalBatches' => 'TotalBatches',
        'totalMsds' => 'TotalMsds',
        'updateStrategy' => 'UpdateStrategy',
        'warnings' => 'Warnings',
        'workerDiffs' => 'WorkerDiffs',
    ];

    public function validate()
    {
        if (\is_array($this->environmentVariableRemovals)) {
            Model::validateArray($this->environmentVariableRemovals);
        }
        if (\is_array($this->environmentVariableUpserts)) {
            Model::validateArray($this->environmentVariableUpserts);
        }
        if (\is_array($this->headDiffs)) {
            Model::validateArray($this->headDiffs);
        }
        if (\is_array($this->previewSummary)) {
            Model::validateArray($this->previewSummary);
        }
        if (\is_array($this->warnings)) {
            Model::validateArray($this->warnings);
        }
        if (\is_array($this->workerDiffs)) {
            Model::validateArray($this->workerDiffs);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->dryRun) {
            $res['DryRun'] = $this->dryRun;
        }

        if (null !== $this->environmentVariableRemovals) {
            if (\is_array($this->environmentVariableRemovals)) {
                $res['EnvironmentVariableRemovals'] = [];
                $n1 = 0;
                foreach ($this->environmentVariableRemovals as $item1) {
                    $res['EnvironmentVariableRemovals'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->environmentVariableUpserts) {
            if (\is_array($this->environmentVariableUpserts)) {
                $res['EnvironmentVariableUpserts'] = [];
                foreach ($this->environmentVariableUpserts as $key1 => $value1) {
                    $res['EnvironmentVariableUpserts'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->headDiffs) {
            if (\is_array($this->headDiffs)) {
                $res['HeadDiffs'] = [];
                $n1 = 0;
                foreach ($this->headDiffs as $item1) {
                    $res['HeadDiffs'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->modelType) {
            $res['ModelType'] = $this->modelType;
        }

        if (null !== $this->preserveHeadPod) {
            $res['PreserveHeadPod'] = $this->preserveHeadPod;
        }

        if (null !== $this->previewSummary) {
            if (\is_array($this->previewSummary)) {
                $res['PreviewSummary'] = [];
                $n1 = 0;
                foreach ($this->previewSummary as $item1) {
                    $res['PreviewSummary'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->servedModelNameChanged) {
            $res['ServedModelNameChanged'] = $this->servedModelNameChanged;
        }

        if (null !== $this->targetModelName) {
            $res['TargetModelName'] = $this->targetModelName;
        }

        if (null !== $this->targetOssPath) {
            $res['TargetOssPath'] = $this->targetOssPath;
        }

        if (null !== $this->taskId) {
            $res['TaskId'] = $this->taskId;
        }

        if (null !== $this->totalBatches) {
            $res['TotalBatches'] = $this->totalBatches;
        }

        if (null !== $this->totalMsds) {
            $res['TotalMsds'] = $this->totalMsds;
        }

        if (null !== $this->updateStrategy) {
            $res['UpdateStrategy'] = $this->updateStrategy;
        }

        if (null !== $this->warnings) {
            if (\is_array($this->warnings)) {
                $res['Warnings'] = [];
                $n1 = 0;
                foreach ($this->warnings as $item1) {
                    $res['Warnings'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->workerDiffs) {
            if (\is_array($this->workerDiffs)) {
                $res['WorkerDiffs'] = [];
                $n1 = 0;
                foreach ($this->workerDiffs as $item1) {
                    $res['WorkerDiffs'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['DryRun'])) {
            $model->dryRun = $map['DryRun'];
        }

        if (isset($map['EnvironmentVariableRemovals'])) {
            if (!empty($map['EnvironmentVariableRemovals'])) {
                $model->environmentVariableRemovals = [];
                $n1 = 0;
                foreach ($map['EnvironmentVariableRemovals'] as $item1) {
                    $model->environmentVariableRemovals[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['EnvironmentVariableUpserts'])) {
            if (!empty($map['EnvironmentVariableUpserts'])) {
                $model->environmentVariableUpserts = [];
                foreach ($map['EnvironmentVariableUpserts'] as $key1 => $value1) {
                    $model->environmentVariableUpserts[$key1] = $value1;
                }
            }
        }

        if (isset($map['HeadDiffs'])) {
            if (!empty($map['HeadDiffs'])) {
                $model->headDiffs = [];
                $n1 = 0;
                foreach ($map['HeadDiffs'] as $item1) {
                    $model->headDiffs[$n1] = headDiffs::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['ModelType'])) {
            $model->modelType = $map['ModelType'];
        }

        if (isset($map['PreserveHeadPod'])) {
            $model->preserveHeadPod = $map['PreserveHeadPod'];
        }

        if (isset($map['PreviewSummary'])) {
            if (!empty($map['PreviewSummary'])) {
                $model->previewSummary = [];
                $n1 = 0;
                foreach ($map['PreviewSummary'] as $item1) {
                    $model->previewSummary[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['ServedModelNameChanged'])) {
            $model->servedModelNameChanged = $map['ServedModelNameChanged'];
        }

        if (isset($map['TargetModelName'])) {
            $model->targetModelName = $map['TargetModelName'];
        }

        if (isset($map['TargetOssPath'])) {
            $model->targetOssPath = $map['TargetOssPath'];
        }

        if (isset($map['TaskId'])) {
            $model->taskId = $map['TaskId'];
        }

        if (isset($map['TotalBatches'])) {
            $model->totalBatches = $map['TotalBatches'];
        }

        if (isset($map['TotalMsds'])) {
            $model->totalMsds = $map['TotalMsds'];
        }

        if (isset($map['UpdateStrategy'])) {
            $model->updateStrategy = $map['UpdateStrategy'];
        }

        if (isset($map['Warnings'])) {
            if (!empty($map['Warnings'])) {
                $model->warnings = [];
                $n1 = 0;
                foreach ($map['Warnings'] as $item1) {
                    $model->warnings[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['WorkerDiffs'])) {
            if (!empty($map['WorkerDiffs'])) {
                $model->workerDiffs = [];
                $n1 = 0;
                foreach ($map['WorkerDiffs'] as $item1) {
                    $model->workerDiffs[$n1] = workerDiffs::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
