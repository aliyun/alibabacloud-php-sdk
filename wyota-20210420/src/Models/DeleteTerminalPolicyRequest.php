<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Wyota\V20210420\Models;

use AlibabaCloud\Dara\Model;

class DeleteTerminalPolicyRequest extends Model
{
    /**
     * @var string
     */
    public $terminalPolicyId;
    protected $_name = [
        'terminalPolicyId' => 'TerminalPolicyId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->terminalPolicyId) {
            $res['TerminalPolicyId'] = $this->terminalPolicyId;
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
        if (isset($map['TerminalPolicyId'])) {
            $model->terminalPolicyId = $map['TerminalPolicyId'];
        }

        return $model;
    }
}
