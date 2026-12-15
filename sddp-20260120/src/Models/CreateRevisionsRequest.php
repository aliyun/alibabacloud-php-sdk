<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sddp\V20260120\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sddp\V20260120\Models\CreateRevisionsRequest\revisionList;

class CreateRevisionsRequest extends Model
{
    /**
     * @var string
     */
    public $clientToken;

    /**
     * @var bool
     */
    public $isSyncReadOnlyResult;

    /**
     * @var revisionList[]
     */
    public $revisionList;
    protected $_name = [
        'clientToken' => 'ClientToken',
        'isSyncReadOnlyResult' => 'IsSyncReadOnlyResult',
        'revisionList' => 'RevisionList',
    ];

    public function validate()
    {
        if (\is_array($this->revisionList)) {
            Model::validateArray($this->revisionList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->clientToken) {
            $res['ClientToken'] = $this->clientToken;
        }

        if (null !== $this->isSyncReadOnlyResult) {
            $res['IsSyncReadOnlyResult'] = $this->isSyncReadOnlyResult;
        }

        if (null !== $this->revisionList) {
            if (\is_array($this->revisionList)) {
                $res['RevisionList'] = [];
                $n1 = 0;
                foreach ($this->revisionList as $item1) {
                    $res['RevisionList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['ClientToken'])) {
            $model->clientToken = $map['ClientToken'];
        }

        if (isset($map['IsSyncReadOnlyResult'])) {
            $model->isSyncReadOnlyResult = $map['IsSyncReadOnlyResult'];
        }

        if (isset($map['RevisionList'])) {
            if (!empty($map['RevisionList'])) {
                $model->revisionList = [];
                $n1 = 0;
                foreach ($map['RevisionList'] as $item1) {
                    $model->revisionList[$n1] = revisionList::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
