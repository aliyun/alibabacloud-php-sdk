<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMyFocusResourceResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var string
     */
    public $resExt;

    /**
     * @var string
     */
    public $resName;

    /**
     * @var string
     */
    public $resType;
    protected $_name = [
        'resExt' => 'resExt',
        'resName' => 'resName',
        'resType' => 'resType',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->resExt) {
            $res['resExt'] = $this->resExt;
        }

        if (null !== $this->resName) {
            $res['resName'] = $this->resName;
        }

        if (null !== $this->resType) {
            $res['resType'] = $this->resType;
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
        if (isset($map['resExt'])) {
            $model->resExt = $map['resExt'];
        }

        if (isset($map['resName'])) {
            $model->resName = $map['resName'];
        }

        if (isset($map['resType'])) {
            $model->resType = $map['resType'];
        }

        return $model;
    }
}
