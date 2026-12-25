<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class WorkspaceGroupMetricTarget extends Model
{
    /**
     * @var int
     */
    public $attempts;

    /**
     * @var int
     */
    public $configurationVersion;

    /**
     * @var string
     */
    public $errorType;

    /**
     * @var string
     */
    public $instanceId;

    /**
     * @var string
     */
    public $lastSuccessfulSampleAt;

    /**
     * @var string
     */
    public $observedAt;

    /**
     * @var string
     */
    public $phase;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var bool
     */
    public $retiring;

    /**
     * @var string
     */
    public $updatedAt;
    protected $_name = [
        'attempts' => 'attempts',
        'configurationVersion' => 'configurationVersion',
        'errorType' => 'errorType',
        'instanceId' => 'instanceId',
        'lastSuccessfulSampleAt' => 'lastSuccessfulSampleAt',
        'observedAt' => 'observedAt',
        'phase' => 'phase',
        'regionId' => 'regionId',
        'retiring' => 'retiring',
        'updatedAt' => 'updatedAt',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->attempts) {
            $res['attempts'] = $this->attempts;
        }

        if (null !== $this->configurationVersion) {
            $res['configurationVersion'] = $this->configurationVersion;
        }

        if (null !== $this->errorType) {
            $res['errorType'] = $this->errorType;
        }

        if (null !== $this->instanceId) {
            $res['instanceId'] = $this->instanceId;
        }

        if (null !== $this->lastSuccessfulSampleAt) {
            $res['lastSuccessfulSampleAt'] = $this->lastSuccessfulSampleAt;
        }

        if (null !== $this->observedAt) {
            $res['observedAt'] = $this->observedAt;
        }

        if (null !== $this->phase) {
            $res['phase'] = $this->phase;
        }

        if (null !== $this->regionId) {
            $res['regionId'] = $this->regionId;
        }

        if (null !== $this->retiring) {
            $res['retiring'] = $this->retiring;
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
        if (isset($map['attempts'])) {
            $model->attempts = $map['attempts'];
        }

        if (isset($map['configurationVersion'])) {
            $model->configurationVersion = $map['configurationVersion'];
        }

        if (isset($map['errorType'])) {
            $model->errorType = $map['errorType'];
        }

        if (isset($map['instanceId'])) {
            $model->instanceId = $map['instanceId'];
        }

        if (isset($map['lastSuccessfulSampleAt'])) {
            $model->lastSuccessfulSampleAt = $map['lastSuccessfulSampleAt'];
        }

        if (isset($map['observedAt'])) {
            $model->observedAt = $map['observedAt'];
        }

        if (isset($map['phase'])) {
            $model->phase = $map['phase'];
        }

        if (isset($map['regionId'])) {
            $model->regionId = $map['regionId'];
        }

        if (isset($map['retiring'])) {
            $model->retiring = $map['retiring'];
        }

        if (isset($map['updatedAt'])) {
            $model->updatedAt = $map['updatedAt'];
        }

        return $model;
    }
}
