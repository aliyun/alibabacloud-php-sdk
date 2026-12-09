<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Foasconsole\V20211028\Models\DescribeCloneNamespaceResponseBody\cloneNamespaces;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\CloneNamespacesNamespaceCloneContextRenamedMetaDataValue;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\DescribeCloneNamespaceResponseBody\cloneNamespaces\namespaceCloneContext\stateCloneContext;

class namespaceCloneContext extends Model
{
    /**
     * @var CloneNamespacesNamespaceCloneContextRenamedMetaDataValue[][]
     */
    public $renamedMetaData;

    /**
     * @var stateCloneContext
     */
    public $stateCloneContext;
    protected $_name = [
        'renamedMetaData' => 'RenamedMetaData',
        'stateCloneContext' => 'StateCloneContext',
    ];

    public function validate()
    {
        if (\is_array($this->renamedMetaData)) {
            Model::validateArray($this->renamedMetaData);
        }
        if (null !== $this->stateCloneContext) {
            $this->stateCloneContext->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->renamedMetaData) {
            if (\is_array($this->renamedMetaData)) {
                $res['RenamedMetaData'] = [];
                foreach ($this->renamedMetaData as $key1 => $value1) {
                    if (\is_array($value1)) {
                        $res['RenamedMetaData'][$key1] = [];
                        $n2 = 0;
                        foreach ($value1 as $item2) {
                            $res['RenamedMetaData'][$key1][$n2] = null !== $item2 ? $item2->toArray($noStream) : $item2;
                            ++$n2;
                        }
                    }
                }
            }
        }

        if (null !== $this->stateCloneContext) {
            $res['StateCloneContext'] = null !== $this->stateCloneContext ? $this->stateCloneContext->toArray($noStream) : $this->stateCloneContext;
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
        if (isset($map['RenamedMetaData'])) {
            if (!empty($map['RenamedMetaData'])) {
                $model->renamedMetaData = [];
                foreach ($map['RenamedMetaData'] as $key1 => $value1) {
                    if (!empty($value1)) {
                        $model->renamedMetaData[$key1] = [];
                        $n2 = 0;
                        foreach ($value1 as $item2) {
                            $model->renamedMetaData[$key1][$n2] = CloneNamespacesNamespaceCloneContextRenamedMetaDataValue::fromMap($item2);
                            ++$n2;
                        }
                    }
                }
            }
        }

        if (isset($map['StateCloneContext'])) {
            $model->stateCloneContext = stateCloneContext::fromMap($map['StateCloneContext']);
        }

        return $model;
    }
}
