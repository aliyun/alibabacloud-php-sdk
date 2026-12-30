<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Promotion\V20161220\Models;

use AlibabaCloud\Dara\Model;

class FindLatestUserCodeRequest extends Model
{
    /**
     * @var int
     */
    public $aliuid;

    /**
     * @var string
     */
    public $definitionCode;
    protected $_name = [
        'aliuid' => 'aliuid',
        'definitionCode' => 'definitionCode',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->aliuid) {
            $res['aliuid'] = $this->aliuid;
        }

        if (null !== $this->definitionCode) {
            $res['definitionCode'] = $this->definitionCode;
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
        if (isset($map['aliuid'])) {
            $model->aliuid = $map['aliuid'];
        }

        if (isset($map['definitionCode'])) {
            $model->definitionCode = $map['definitionCode'];
        }

        return $model;
    }
}
