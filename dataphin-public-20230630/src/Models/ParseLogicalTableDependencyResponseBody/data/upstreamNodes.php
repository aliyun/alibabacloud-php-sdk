<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\ParseLogicalTableDependencyResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\ParseLogicalTableDependencyResponseBody\data\upstreamNodes\dependencyPeriod;

class upstreamNodes extends Model
{
    /**
     * @var bool
     */
    public $addManually;

    /**
     * @var bool
     */
    public $autoParse;

    /**
     * @var string
     */
    public $bizType;

    /**
     * @var string[]
     */
    public $dependFields;

    /**
     * @var dependencyPeriod
     */
    public $dependencyPeriod;

    /**
     * @var string
     */
    public $dependencyStrategy;

    /**
     * @var string
     */
    public $edgeDependencyStrategy;

    /**
     * @var string[]
     */
    public $effectFields;

    /**
     * @var string
     */
    public $nodeId;

    /**
     * @var string
     */
    public $nodeName;

    /**
     * @var string
     */
    public $nodeOutputName;

    /**
     * @var string
     */
    public $nodeOutputTableName;

    /**
     * @var string
     */
    public $nodeType;

    /**
     * @var bool
     */
    public $selfDepend;

    /**
     * @var bool
     */
    public $valid;
    protected $_name = [
        'addManually' => 'AddManually',
        'autoParse' => 'AutoParse',
        'bizType' => 'BizType',
        'dependFields' => 'DependFields',
        'dependencyPeriod' => 'DependencyPeriod',
        'dependencyStrategy' => 'DependencyStrategy',
        'edgeDependencyStrategy' => 'EdgeDependencyStrategy',
        'effectFields' => 'EffectFields',
        'nodeId' => 'NodeId',
        'nodeName' => 'NodeName',
        'nodeOutputName' => 'NodeOutputName',
        'nodeOutputTableName' => 'NodeOutputTableName',
        'nodeType' => 'NodeType',
        'selfDepend' => 'SelfDepend',
        'valid' => 'Valid',
    ];

    public function validate()
    {
        if (\is_array($this->dependFields)) {
            Model::validateArray($this->dependFields);
        }
        if (null !== $this->dependencyPeriod) {
            $this->dependencyPeriod->validate();
        }
        if (\is_array($this->effectFields)) {
            Model::validateArray($this->effectFields);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->addManually) {
            $res['AddManually'] = $this->addManually;
        }

        if (null !== $this->autoParse) {
            $res['AutoParse'] = $this->autoParse;
        }

        if (null !== $this->bizType) {
            $res['BizType'] = $this->bizType;
        }

        if (null !== $this->dependFields) {
            if (\is_array($this->dependFields)) {
                $res['DependFields'] = [];
                $n1 = 0;
                foreach ($this->dependFields as $item1) {
                    $res['DependFields'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->dependencyPeriod) {
            $res['DependencyPeriod'] = null !== $this->dependencyPeriod ? $this->dependencyPeriod->toArray($noStream) : $this->dependencyPeriod;
        }

        if (null !== $this->dependencyStrategy) {
            $res['DependencyStrategy'] = $this->dependencyStrategy;
        }

        if (null !== $this->edgeDependencyStrategy) {
            $res['EdgeDependencyStrategy'] = $this->edgeDependencyStrategy;
        }

        if (null !== $this->effectFields) {
            if (\is_array($this->effectFields)) {
                $res['EffectFields'] = [];
                $n1 = 0;
                foreach ($this->effectFields as $item1) {
                    $res['EffectFields'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->nodeId) {
            $res['NodeId'] = $this->nodeId;
        }

        if (null !== $this->nodeName) {
            $res['NodeName'] = $this->nodeName;
        }

        if (null !== $this->nodeOutputName) {
            $res['NodeOutputName'] = $this->nodeOutputName;
        }

        if (null !== $this->nodeOutputTableName) {
            $res['NodeOutputTableName'] = $this->nodeOutputTableName;
        }

        if (null !== $this->nodeType) {
            $res['NodeType'] = $this->nodeType;
        }

        if (null !== $this->selfDepend) {
            $res['SelfDepend'] = $this->selfDepend;
        }

        if (null !== $this->valid) {
            $res['Valid'] = $this->valid;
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
        if (isset($map['AddManually'])) {
            $model->addManually = $map['AddManually'];
        }

        if (isset($map['AutoParse'])) {
            $model->autoParse = $map['AutoParse'];
        }

        if (isset($map['BizType'])) {
            $model->bizType = $map['BizType'];
        }

        if (isset($map['DependFields'])) {
            if (!empty($map['DependFields'])) {
                $model->dependFields = [];
                $n1 = 0;
                foreach ($map['DependFields'] as $item1) {
                    $model->dependFields[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['DependencyPeriod'])) {
            $model->dependencyPeriod = dependencyPeriod::fromMap($map['DependencyPeriod']);
        }

        if (isset($map['DependencyStrategy'])) {
            $model->dependencyStrategy = $map['DependencyStrategy'];
        }

        if (isset($map['EdgeDependencyStrategy'])) {
            $model->edgeDependencyStrategy = $map['EdgeDependencyStrategy'];
        }

        if (isset($map['EffectFields'])) {
            if (!empty($map['EffectFields'])) {
                $model->effectFields = [];
                $n1 = 0;
                foreach ($map['EffectFields'] as $item1) {
                    $model->effectFields[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['NodeId'])) {
            $model->nodeId = $map['NodeId'];
        }

        if (isset($map['NodeName'])) {
            $model->nodeName = $map['NodeName'];
        }

        if (isset($map['NodeOutputName'])) {
            $model->nodeOutputName = $map['NodeOutputName'];
        }

        if (isset($map['NodeOutputTableName'])) {
            $model->nodeOutputTableName = $map['NodeOutputTableName'];
        }

        if (isset($map['NodeType'])) {
            $model->nodeType = $map['NodeType'];
        }

        if (isset($map['SelfDepend'])) {
            $model->selfDepend = $map['SelfDepend'];
        }

        if (isset($map['Valid'])) {
            $model->valid = $map['Valid'];
        }

        return $model;
    }
}
