<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models\ListSessionScanMessagesResponseBody\items\creditConfirmation;

use AlibabaCloud\Dara\Model;

class candidates extends Model
{
    /**
     * @var string
     */
    public $displayName;

    /**
     * @var string
     */
    public $skillCode;
    protected $_name = [
        'displayName' => 'displayName',
        'skillCode' => 'skillCode',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->displayName) {
            $res['displayName'] = $this->displayName;
        }

        if (null !== $this->skillCode) {
            $res['skillCode'] = $this->skillCode;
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
        if (isset($map['displayName'])) {
            $model->displayName = $map['displayName'];
        }

        if (isset($map['skillCode'])) {
            $model->skillCode = $map['skillCode'];
        }

        return $model;
    }
}
