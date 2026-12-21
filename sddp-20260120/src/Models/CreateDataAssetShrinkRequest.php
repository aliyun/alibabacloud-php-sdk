<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sddp\V20260120\Models;

use AlibabaCloud\Dara\Model;

class CreateDataAssetShrinkRequest extends Model
{
    /**
     * @var string
     */
    public $dataAssetListShrink;

    /**
     * @var string
     */
    public $lang;
    protected $_name = [
        'dataAssetListShrink' => 'DataAssetList',
        'lang' => 'Lang',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->dataAssetListShrink) {
            $res['DataAssetList'] = $this->dataAssetListShrink;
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
            $model->dataAssetListShrink = $map['DataAssetList'];
        }

        if (isset($map['Lang'])) {
            $model->lang = $map['Lang'];
        }

        return $model;
    }
}
