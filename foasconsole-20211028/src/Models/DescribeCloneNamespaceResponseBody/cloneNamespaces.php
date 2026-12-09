<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Foasconsole\V20211028\Models\DescribeCloneNamespaceResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\DescribeCloneNamespaceResponseBody\cloneNamespaces\namespaceCloneConf;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\DescribeCloneNamespaceResponseBody\cloneNamespaces\namespaceCloneContext;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\DescribeCloneNamespaceResponseBody\cloneNamespaces\namespaceCloneProgress;

class cloneNamespaces extends Model
{
    /**
     * @var string
     */
    public $failure;

    /**
     * @var namespaceCloneConf
     */
    public $namespaceCloneConf;

    /**
     * @var namespaceCloneContext
     */
    public $namespaceCloneContext;

    /**
     * @var string
     */
    public $namespaceCloneId;

    /**
     * @var namespaceCloneProgress[]
     */
    public $namespaceCloneProgress;

    /**
     * @var string
     */
    public $sourceInstanceId;

    /**
     * @var string
     */
    public $sourceInstanceName;

    /**
     * @var string
     */
    public $sourceNamespace;

    /**
     * @var string
     */
    public $sourceWorkspace;

    /**
     * @var string
     */
    public $state;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $targetInstanceId;

    /**
     * @var string
     */
    public $targetInstanceName;

    /**
     * @var string
     */
    public $targetNamespace;

    /**
     * @var string
     */
    public $targetWorkspace;
    protected $_name = [
        'failure' => 'Failure',
        'namespaceCloneConf' => 'NamespaceCloneConf',
        'namespaceCloneContext' => 'NamespaceCloneContext',
        'namespaceCloneId' => 'NamespaceCloneId',
        'namespaceCloneProgress' => 'NamespaceCloneProgress',
        'sourceInstanceId' => 'SourceInstanceId',
        'sourceInstanceName' => 'SourceInstanceName',
        'sourceNamespace' => 'SourceNamespace',
        'sourceWorkspace' => 'SourceWorkspace',
        'state' => 'State',
        'status' => 'Status',
        'targetInstanceId' => 'TargetInstanceId',
        'targetInstanceName' => 'TargetInstanceName',
        'targetNamespace' => 'TargetNamespace',
        'targetWorkspace' => 'TargetWorkspace',
    ];

    public function validate()
    {
        if (null !== $this->namespaceCloneConf) {
            $this->namespaceCloneConf->validate();
        }
        if (null !== $this->namespaceCloneContext) {
            $this->namespaceCloneContext->validate();
        }
        if (\is_array($this->namespaceCloneProgress)) {
            Model::validateArray($this->namespaceCloneProgress);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->failure) {
            $res['Failure'] = $this->failure;
        }

        if (null !== $this->namespaceCloneConf) {
            $res['NamespaceCloneConf'] = null !== $this->namespaceCloneConf ? $this->namespaceCloneConf->toArray($noStream) : $this->namespaceCloneConf;
        }

        if (null !== $this->namespaceCloneContext) {
            $res['NamespaceCloneContext'] = null !== $this->namespaceCloneContext ? $this->namespaceCloneContext->toArray($noStream) : $this->namespaceCloneContext;
        }

        if (null !== $this->namespaceCloneId) {
            $res['NamespaceCloneId'] = $this->namespaceCloneId;
        }

        if (null !== $this->namespaceCloneProgress) {
            if (\is_array($this->namespaceCloneProgress)) {
                $res['NamespaceCloneProgress'] = [];
                $n1 = 0;
                foreach ($this->namespaceCloneProgress as $item1) {
                    $res['NamespaceCloneProgress'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->sourceInstanceId) {
            $res['SourceInstanceId'] = $this->sourceInstanceId;
        }

        if (null !== $this->sourceInstanceName) {
            $res['SourceInstanceName'] = $this->sourceInstanceName;
        }

        if (null !== $this->sourceNamespace) {
            $res['SourceNamespace'] = $this->sourceNamespace;
        }

        if (null !== $this->sourceWorkspace) {
            $res['SourceWorkspace'] = $this->sourceWorkspace;
        }

        if (null !== $this->state) {
            $res['State'] = $this->state;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->targetInstanceId) {
            $res['TargetInstanceId'] = $this->targetInstanceId;
        }

        if (null !== $this->targetInstanceName) {
            $res['TargetInstanceName'] = $this->targetInstanceName;
        }

        if (null !== $this->targetNamespace) {
            $res['TargetNamespace'] = $this->targetNamespace;
        }

        if (null !== $this->targetWorkspace) {
            $res['TargetWorkspace'] = $this->targetWorkspace;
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
        if (isset($map['Failure'])) {
            $model->failure = $map['Failure'];
        }

        if (isset($map['NamespaceCloneConf'])) {
            $model->namespaceCloneConf = namespaceCloneConf::fromMap($map['NamespaceCloneConf']);
        }

        if (isset($map['NamespaceCloneContext'])) {
            $model->namespaceCloneContext = namespaceCloneContext::fromMap($map['NamespaceCloneContext']);
        }

        if (isset($map['NamespaceCloneId'])) {
            $model->namespaceCloneId = $map['NamespaceCloneId'];
        }

        if (isset($map['NamespaceCloneProgress'])) {
            if (!empty($map['NamespaceCloneProgress'])) {
                $model->namespaceCloneProgress = [];
                $n1 = 0;
                foreach ($map['NamespaceCloneProgress'] as $item1) {
                    $model->namespaceCloneProgress[$n1] = namespaceCloneProgress::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['SourceInstanceId'])) {
            $model->sourceInstanceId = $map['SourceInstanceId'];
        }

        if (isset($map['SourceInstanceName'])) {
            $model->sourceInstanceName = $map['SourceInstanceName'];
        }

        if (isset($map['SourceNamespace'])) {
            $model->sourceNamespace = $map['SourceNamespace'];
        }

        if (isset($map['SourceWorkspace'])) {
            $model->sourceWorkspace = $map['SourceWorkspace'];
        }

        if (isset($map['State'])) {
            $model->state = $map['State'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['TargetInstanceId'])) {
            $model->targetInstanceId = $map['TargetInstanceId'];
        }

        if (isset($map['TargetInstanceName'])) {
            $model->targetInstanceName = $map['TargetInstanceName'];
        }

        if (isset($map['TargetNamespace'])) {
            $model->targetNamespace = $map['TargetNamespace'];
        }

        if (isset($map['TargetWorkspace'])) {
            $model->targetWorkspace = $map['TargetWorkspace'];
        }

        return $model;
    }
}
