<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Wyota\V20210420\Models;

use AlibabaCloud\Dara\Model;

class DeleteInvitationCodeRequest extends Model
{
    /**
     * @var string
     */
    public $invitationCode;
    protected $_name = [
        'invitationCode' => 'InvitationCode',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->invitationCode) {
            $res['InvitationCode'] = $this->invitationCode;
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
        if (isset($map['InvitationCode'])) {
            $model->invitationCode = $map['InvitationCode'];
        }

        return $model;
    }
}
