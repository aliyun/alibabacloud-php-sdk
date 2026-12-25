<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class VerifyItsmOperatorRequest extends Model
{
    /**
     * @var string
     */
    public $contactId;

    /**
     * @var string
     */
    public $phone;

    /**
     * @var string
     */
    public $phoneCode;

    /**
     * @var string
     */
    public $session;

    /**
     * @var string
     */
    public $workspace;
    protected $_name = [
        'contactId' => 'contactId',
        'phone' => 'phone',
        'phoneCode' => 'phoneCode',
        'session' => 'session',
        'workspace' => 'workspace',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->contactId) {
            $res['contactId'] = $this->contactId;
        }

        if (null !== $this->phone) {
            $res['phone'] = $this->phone;
        }

        if (null !== $this->phoneCode) {
            $res['phoneCode'] = $this->phoneCode;
        }

        if (null !== $this->session) {
            $res['session'] = $this->session;
        }

        if (null !== $this->workspace) {
            $res['workspace'] = $this->workspace;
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
        if (isset($map['contactId'])) {
            $model->contactId = $map['contactId'];
        }

        if (isset($map['phone'])) {
            $model->phone = $map['phone'];
        }

        if (isset($map['phoneCode'])) {
            $model->phoneCode = $map['phoneCode'];
        }

        if (isset($map['session'])) {
            $model->session = $map['session'];
        }

        if (isset($map['workspace'])) {
            $model->workspace = $map['workspace'];
        }

        return $model;
    }
}
