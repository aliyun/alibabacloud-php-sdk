<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Foasconsole\V20211028\Models\DescribeCloneNamespaceResponseBody\cloneNamespaces;

use AlibabaCloud\Dara\Model;

class namespaceCloneConf extends Model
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
    public $errorHandlingMode;

    /**
     * @var string[]
     */
    public $selectedCloneTypes;

    /**
     * @var string
     */
    public $storageType;
    protected $_name = [
        'cloneDeploymentWithState' => 'CloneDeploymentWithState',
        'cloneType' => 'CloneType',
        'cloneVersion' => 'CloneVersion',
        'errorHandlingMode' => 'ErrorHandlingMode',
        'selectedCloneTypes' => 'SelectedCloneTypes',
        'storageType' => 'StorageType',
    ];

    public function validate()
    {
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

        if (null !== $this->errorHandlingMode) {
            $res['ErrorHandlingMode'] = $this->errorHandlingMode;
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

        if (null !== $this->storageType) {
            $res['StorageType'] = $this->storageType;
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

        if (isset($map['ErrorHandlingMode'])) {
            $model->errorHandlingMode = $map['ErrorHandlingMode'];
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

        if (isset($map['StorageType'])) {
            $model->storageType = $map['StorageType'];
        }

        return $model;
    }
}
