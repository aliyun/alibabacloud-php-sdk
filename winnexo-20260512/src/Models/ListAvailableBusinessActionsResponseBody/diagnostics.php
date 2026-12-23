<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models\ListAvailableBusinessActionsResponseBody;

use AlibabaCloud\Dara\Model;

class diagnostics extends Model
{
    /**
     * @var string
     */
    public $hint;

    /**
     * @var string
     */
    public $reasonCode;
    protected $_name = [
        'hint' => 'hint',
        'reasonCode' => 'reasonCode',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->hint) {
            $res['hint'] = $this->hint;
        }

        if (null !== $this->reasonCode) {
            $res['reasonCode'] = $this->reasonCode;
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
        if (isset($map['hint'])) {
            $model->hint = $map['hint'];
        }

        if (isset($map['reasonCode'])) {
            $model->reasonCode = $map['reasonCode'];
        }

        return $model;
    }
}
