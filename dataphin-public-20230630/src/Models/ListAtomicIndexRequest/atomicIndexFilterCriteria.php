<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\ListAtomicIndexRequest;

use AlibabaCloud\Dara\Model;

class atomicIndexFilterCriteria extends Model
{
    /**
     * @var string
     */
    public $atomIndexType;

    /**
     * @var string[]
     */
    public $bizEntityIdList;

    /**
     * @var string[]
     */
    public $statusList;
    protected $_name = [
        'atomIndexType' => 'AtomIndexType',
        'bizEntityIdList' => 'BizEntityIdList',
        'statusList' => 'StatusList',
    ];

    public function validate()
    {
        if (\is_array($this->bizEntityIdList)) {
            Model::validateArray($this->bizEntityIdList);
        }
        if (\is_array($this->statusList)) {
            Model::validateArray($this->statusList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->atomIndexType) {
            $res['AtomIndexType'] = $this->atomIndexType;
        }

        if (null !== $this->bizEntityIdList) {
            if (\is_array($this->bizEntityIdList)) {
                $res['BizEntityIdList'] = [];
                $n1 = 0;
                foreach ($this->bizEntityIdList as $item1) {
                    $res['BizEntityIdList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->statusList) {
            if (\is_array($this->statusList)) {
                $res['StatusList'] = [];
                $n1 = 0;
                foreach ($this->statusList as $item1) {
                    $res['StatusList'][$n1] = $item1;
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
        if (isset($map['AtomIndexType'])) {
            $model->atomIndexType = $map['AtomIndexType'];
        }

        if (isset($map['BizEntityIdList'])) {
            if (!empty($map['BizEntityIdList'])) {
                $model->bizEntityIdList = [];
                $n1 = 0;
                foreach ($map['BizEntityIdList'] as $item1) {
                    $model->bizEntityIdList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['StatusList'])) {
            if (!empty($map['StatusList'])) {
                $model->statusList = [];
                $n1 = 0;
                foreach ($map['StatusList'] as $item1) {
                    $model->statusList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
