<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Foasconsole\V20211028\Models\DescribeCloneNamespaceResponseBody\cloneNamespaces;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\DescribeCloneNamespaceResponseBody\cloneNamespaces\namespaceCloneProgress\cloneProgress;

class namespaceCloneProgress extends Model
{
    /**
     * @var cloneProgress
     */
    public $cloneProgress;

    /**
     * @var string
     */
    public $resourceKind;
    protected $_name = [
        'cloneProgress' => 'CloneProgress',
        'resourceKind' => 'ResourceKind',
    ];

    public function validate()
    {
        if (null !== $this->cloneProgress) {
            $this->cloneProgress->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->cloneProgress) {
            $res['CloneProgress'] = null !== $this->cloneProgress ? $this->cloneProgress->toArray($noStream) : $this->cloneProgress;
        }

        if (null !== $this->resourceKind) {
            $res['ResourceKind'] = $this->resourceKind;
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
        if (isset($map['CloneProgress'])) {
            $model->cloneProgress = cloneProgress::fromMap($map['CloneProgress']);
        }

        if (isset($map['ResourceKind'])) {
            $model->resourceKind = $map['ResourceKind'];
        }

        return $model;
    }
}
