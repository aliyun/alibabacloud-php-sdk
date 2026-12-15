<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\DlfNext\V20250310\Models;

use AlibabaCloud\Dara\Model;

class CleanRoomRun extends Model
{
    /**
     * @var string
     */
    public $analysisName;

    /**
     * @var CleanRoomRunAsset[]
     */
    public $assets;

    /**
     * @var string
     */
    public $cleanRoomId;

    /**
     * @var string
     */
    public $contentSha256;

    /**
     * @var int
     */
    public $createdAt;

    /**
     * @var string
     */
    public $errorMessage;

    /**
     * @var int
     */
    public $finishedAt;

    /**
     * @var CleanRoomRunOutput[]
     */
    public $outputs;

    /**
     * @var string[]
     */
    public $parameters;

    /**
     * @var int
     */
    public $revision;

    /**
     * @var string
     */
    public $runId;

    /**
     * @var string
     */
    public $runnerAlias;

    /**
     * @var string
     */
    public $runtimeType;

    /**
     * @var int
     */
    public $startedAt;

    /**
     * @var string
     */
    public $status;
    protected $_name = [
        'analysisName' => 'analysisName',
        'assets' => 'assets',
        'cleanRoomId' => 'cleanRoomId',
        'contentSha256' => 'contentSha256',
        'createdAt' => 'createdAt',
        'errorMessage' => 'errorMessage',
        'finishedAt' => 'finishedAt',
        'outputs' => 'outputs',
        'parameters' => 'parameters',
        'revision' => 'revision',
        'runId' => 'runId',
        'runnerAlias' => 'runnerAlias',
        'runtimeType' => 'runtimeType',
        'startedAt' => 'startedAt',
        'status' => 'status',
    ];

    public function validate()
    {
        if (\is_array($this->assets)) {
            Model::validateArray($this->assets);
        }
        if (\is_array($this->outputs)) {
            Model::validateArray($this->outputs);
        }
        if (\is_array($this->parameters)) {
            Model::validateArray($this->parameters);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->analysisName) {
            $res['analysisName'] = $this->analysisName;
        }

        if (null !== $this->assets) {
            if (\is_array($this->assets)) {
                $res['assets'] = [];
                $n1 = 0;
                foreach ($this->assets as $item1) {
                    $res['assets'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->cleanRoomId) {
            $res['cleanRoomId'] = $this->cleanRoomId;
        }

        if (null !== $this->contentSha256) {
            $res['contentSha256'] = $this->contentSha256;
        }

        if (null !== $this->createdAt) {
            $res['createdAt'] = $this->createdAt;
        }

        if (null !== $this->errorMessage) {
            $res['errorMessage'] = $this->errorMessage;
        }

        if (null !== $this->finishedAt) {
            $res['finishedAt'] = $this->finishedAt;
        }

        if (null !== $this->outputs) {
            if (\is_array($this->outputs)) {
                $res['outputs'] = [];
                $n1 = 0;
                foreach ($this->outputs as $item1) {
                    $res['outputs'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->parameters) {
            if (\is_array($this->parameters)) {
                $res['parameters'] = [];
                foreach ($this->parameters as $key1 => $value1) {
                    $res['parameters'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->revision) {
            $res['revision'] = $this->revision;
        }

        if (null !== $this->runId) {
            $res['runId'] = $this->runId;
        }

        if (null !== $this->runnerAlias) {
            $res['runnerAlias'] = $this->runnerAlias;
        }

        if (null !== $this->runtimeType) {
            $res['runtimeType'] = $this->runtimeType;
        }

        if (null !== $this->startedAt) {
            $res['startedAt'] = $this->startedAt;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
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
        if (isset($map['analysisName'])) {
            $model->analysisName = $map['analysisName'];
        }

        if (isset($map['assets'])) {
            if (!empty($map['assets'])) {
                $model->assets = [];
                $n1 = 0;
                foreach ($map['assets'] as $item1) {
                    $model->assets[$n1] = CleanRoomRunAsset::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['cleanRoomId'])) {
            $model->cleanRoomId = $map['cleanRoomId'];
        }

        if (isset($map['contentSha256'])) {
            $model->contentSha256 = $map['contentSha256'];
        }

        if (isset($map['createdAt'])) {
            $model->createdAt = $map['createdAt'];
        }

        if (isset($map['errorMessage'])) {
            $model->errorMessage = $map['errorMessage'];
        }

        if (isset($map['finishedAt'])) {
            $model->finishedAt = $map['finishedAt'];
        }

        if (isset($map['outputs'])) {
            if (!empty($map['outputs'])) {
                $model->outputs = [];
                $n1 = 0;
                foreach ($map['outputs'] as $item1) {
                    $model->outputs[$n1] = CleanRoomRunOutput::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['parameters'])) {
            if (!empty($map['parameters'])) {
                $model->parameters = [];
                foreach ($map['parameters'] as $key1 => $value1) {
                    $model->parameters[$key1] = $value1;
                }
            }
        }

        if (isset($map['revision'])) {
            $model->revision = $map['revision'];
        }

        if (isset($map['runId'])) {
            $model->runId = $map['runId'];
        }

        if (isset($map['runnerAlias'])) {
            $model->runnerAlias = $map['runnerAlias'];
        }

        if (isset($map['runtimeType'])) {
            $model->runtimeType = $map['runtimeType'];
        }

        if (isset($map['startedAt'])) {
            $model->startedAt = $map['startedAt'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        return $model;
    }
}
