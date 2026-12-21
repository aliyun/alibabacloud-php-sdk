<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sddp\V20260120\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sddp\V20260120\Models\CreateDataAssetRequest\dataAssetList;

class CreateDataAssetRequest extends Model
{
    /**
     * @var dataAssetList[]
     */
    public $dataAssetList;

    /**
     * @var string
     */
    public $lang;
    protected $_name = [
        'dataAssetList' => 'DataAssetList',
        'lang' => 'Lang',
    ];

    public function validate()
    {
        if (\is_array($this->dataAssetList)) {
            Model::validateArray($this->dataAssetList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->dataAssetList) {
            if (\is_array($this->dataAssetList)) {
                $res['DataAssetList'] = [];
                $n1 = 0;
                foreach ($this->dataAssetList as $item1) {
                    $res['DataAssetList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->lang) {
            $res['Lang'] = $this->lang;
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
        if (isset($map['DataAssetList'])) {
            if (!empty($map['DataAssetList'])) {
                $model->dataAssetList = [];
                $n1 = 0;
                foreach ($map['DataAssetList'] as $item1) {
                    $model->dataAssetList[$n1] = dataAssetList::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Lang'])) {
            $model->lang = $map['Lang'];
        }

        return $model;
    }
}
