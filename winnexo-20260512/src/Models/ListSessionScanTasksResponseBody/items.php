<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models\ListSessionScanTasksResponseBody;

use AlibabaCloud\Dara\Model;

class items extends Model
{
    /**
     * @var string
     */
    public $analysisType;

    /**
     * @var string
     */
    public $definitionId;

    /**
     * @var string
     */
    public $executionMode;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $nextRunAt;

    /**
     * @var string
     */
    public $scenario;

    /**
     * @var bool
     */
    public $scheduleEnabled;

    /**
     * @var string
     */
    public $updatedAt;

    /**
     * @var int
     */
    public $version;
    protected $_name = [
        'analysisType' => 'analysisType',
        'definitionId' => 'definitionId',
        'executionMode' => 'executionMode',
        'name' => 'name',
        'nextRunAt' => 'nextRunAt',
        'scenario' => 'scenario',
        'scheduleEnabled' => 'scheduleEnabled',
        'updatedAt' => 'updatedAt',
        'version' => 'version',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->analysisType) {
            $res['analysisType'] = $this->analysisType;
        }

        if (null !== $this->definitionId) {
            $res['definitionId'] = $this->definitionId;
        }

        if (null !== $this->executionMode) {
            $res['executionMode'] = $this->executionMode;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->nextRunAt) {
            $res['nextRunAt'] = $this->nextRunAt;
        }

        if (null !== $this->scenario) {
            $res['scenario'] = $this->scenario;
        }

        if (null !== $this->scheduleEnabled) {
            $res['scheduleEnabled'] = $this->scheduleEnabled;
        }

        if (null !== $this->updatedAt) {
            $res['updatedAt'] = $this->updatedAt;
        }

        if (null !== $this->version) {
            $res['version'] = $this->version;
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
        if (isset($map['analysisType'])) {
            $model->analysisType = $map['analysisType'];
        }

        if (isset($map['definitionId'])) {
            $model->definitionId = $map['definitionId'];
        }

        if (isset($map['executionMode'])) {
            $model->executionMode = $map['executionMode'];
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['nextRunAt'])) {
            $model->nextRunAt = $map['nextRunAt'];
        }

        if (isset($map['scenario'])) {
            $model->scenario = $map['scenario'];
        }

        if (isset($map['scheduleEnabled'])) {
            $model->scheduleEnabled = $map['scheduleEnabled'];
        }

        if (isset($map['updatedAt'])) {
            $model->updatedAt = $map['updatedAt'];
        }

        if (isset($map['version'])) {
            $model->version = $map['version'];
        }

        return $model;
    }
}
