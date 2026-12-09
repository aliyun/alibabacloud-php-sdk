<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Foasconsole\V20211028\Models;

use AlibabaCloud\Dara\Model;

class CloneNamespaceRequest extends Model
{
    /**
     * @var bool
     */
    public $cloneDeploymentWithState;

    /**
     * @var string
     */
    public $cloneType;

    /**
     * @var string
     */
    public $cloneVersion;

    /**
     * @var string
     */
    public $deploymentCloneType;

    /**
     * @var string[]
     */
    public $deploymentIds;

    /**
     * @var string
     */
    public $errorHandlingMode;

    /**
     * @var string
     */
    public $region;

    /**
     * @var string
     */
    public $runningStreamDeploymentCloneMode;

    /**
     * @var string[]
     */
    public $selectedCloneTypes;

    /**
     * @var string
     */
    public $sourceInstanceId;

    /**
     * @var string
     */
    public $sourceNamespace;

    /**
     * @var string
     */
    public $targetInstanceId;

    /**
     * @var string
     */
    public $targetNamespace;
    protected $_name = [
        'cloneDeploymentWithState' => 'CloneDeploymentWithState',
        'cloneType' => 'CloneType',
        'cloneVersion' => 'CloneVersion',
        'deploymentCloneType' => 'DeploymentCloneType',
        'deploymentIds' => 'DeploymentIds',
        'errorHandlingMode' => 'ErrorHandlingMode',
        'region' => 'Region',
        'runningStreamDeploymentCloneMode' => 'RunningStreamDeploymentCloneMode',
        'selectedCloneTypes' => 'SelectedCloneTypes',
        'sourceInstanceId' => 'SourceInstanceId',
        'sourceNamespace' => 'SourceNamespace',
        'targetInstanceId' => 'TargetInstanceId',
        'targetNamespace' => 'TargetNamespace',
    ];

    public function validate()
    {
        if (\is_array($this->deploymentIds)) {
            Model::validateArray($this->deploymentIds);
        }
        if (\is_array($this->selectedCloneTypes)) {
            Model::validateArray($this->selectedCloneTypes);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->cloneDeploymentWithState) {
            $res['CloneDeploymentWithState'] = $this->cloneDeploymentWithState;
        }

        if (null !== $this->cloneType) {
            $res['CloneType'] = $this->cloneType;
        }

        if (null !== $this->cloneVersion) {
            $res['CloneVersion'] = $this->cloneVersion;
        }

        if (null !== $this->deploymentCloneType) {
            $res['DeploymentCloneType'] = $this->deploymentCloneType;
        }

        if (null !== $this->deploymentIds) {
            if (\is_array($this->deploymentIds)) {
                $res['DeploymentIds'] = [];
                $n1 = 0;
                foreach ($this->deploymentIds as $item1) {
                    $res['DeploymentIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->errorHandlingMode) {
            $res['ErrorHandlingMode'] = $this->errorHandlingMode;
        }

        if (null !== $this->region) {
            $res['Region'] = $this->region;
        }

        if (null !== $this->runningStreamDeploymentCloneMode) {
            $res['RunningStreamDeploymentCloneMode'] = $this->runningStreamDeploymentCloneMode;
        }

        if (null !== $this->selectedCloneTypes) {
            if (\is_array($this->selectedCloneTypes)) {
                $res['SelectedCloneTypes'] = [];
                $n1 = 0;
                foreach ($this->selectedCloneTypes as $item1) {
                    $res['SelectedCloneTypes'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->sourceInstanceId) {
            $res['SourceInstanceId'] = $this->sourceInstanceId;
        }

        if (null !== $this->sourceNamespace) {
            $res['SourceNamespace'] = $this->sourceNamespace;
        }

        if (null !== $this->targetInstanceId) {
            $res['TargetInstanceId'] = $this->targetInstanceId;
        }

        if (null !== $this->targetNamespace) {
            $res['TargetNamespace'] = $this->targetNamespace;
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
        if (isset($map['CloneDeploymentWithState'])) {
            $model->cloneDeploymentWithState = $map['CloneDeploymentWithState'];
        }

        if (isset($map['CloneType'])) {
            $model->cloneType = $map['CloneType'];
        }

        if (isset($map['CloneVersion'])) {
            $model->cloneVersion = $map['CloneVersion'];
        }

        if (isset($map['DeploymentCloneType'])) {
            $model->deploymentCloneType = $map['DeploymentCloneType'];
        }

        if (isset($map['DeploymentIds'])) {
            if (!empty($map['DeploymentIds'])) {
                $model->deploymentIds = [];
                $n1 = 0;
                foreach ($map['DeploymentIds'] as $item1) {
                    $model->deploymentIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['ErrorHandlingMode'])) {
            $model->errorHandlingMode = $map['ErrorHandlingMode'];
        }

        if (isset($map['Region'])) {
            $model->region = $map['Region'];
        }

        if (isset($map['RunningStreamDeploymentCloneMode'])) {
            $model->runningStreamDeploymentCloneMode = $map['RunningStreamDeploymentCloneMode'];
        }

        if (isset($map['SelectedCloneTypes'])) {
            if (!empty($map['SelectedCloneTypes'])) {
                $model->selectedCloneTypes = [];
                $n1 = 0;
                foreach ($map['SelectedCloneTypes'] as $item1) {
                    $model->selectedCloneTypes[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['SourceInstanceId'])) {
            $model->sourceInstanceId = $map['SourceInstanceId'];
        }

        if (isset($map['SourceNamespace'])) {
            $model->sourceNamespace = $map['SourceNamespace'];
        }

        if (isset($map['TargetInstanceId'])) {
            $model->targetInstanceId = $map['TargetInstanceId'];
        }

        if (isset($map['TargetNamespace'])) {
            $model->targetNamespace = $map['TargetNamespace'];
        }

        return $model;
    }
}
