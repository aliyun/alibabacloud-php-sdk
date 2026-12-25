<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\ListBizConditionRequest;

use AlibabaCloud\Dara\Model;

class searchCriteria extends Model
{
    /**
     * @var string
     */
    public $keyword;

    /**
     * @var string[]
     */
    public $ownerIdList;
    protected $_name = [
        'keyword' => 'Keyword',
        'ownerIdList' => 'OwnerIdList',
    ];

    public function validate()
    {
        if (\is_array($this->ownerIdList)) {
            Model::validateArray($this->ownerIdList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->keyword) {
            $res['Keyword'] = $this->keyword;
        }

        if (null !== $this->ownerIdList) {
            if (\is_array($this->ownerIdList)) {
                $res['OwnerIdList'] = [];
                $n1 = 0;
                foreach ($this->ownerIdList as $item1) {
                    $res['OwnerIdList'][$n1] = $item1;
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
        if (isset($map['Keyword'])) {
            $model->keyword = $map['Keyword'];
        }

        if (isset($map['OwnerIdList'])) {
            if (!empty($map['OwnerIdList'])) {
                $model->ownerIdList = [];
                $n1 = 0;
                foreach ($map['OwnerIdList'] as $item1) {
                    $model->ownerIdList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
