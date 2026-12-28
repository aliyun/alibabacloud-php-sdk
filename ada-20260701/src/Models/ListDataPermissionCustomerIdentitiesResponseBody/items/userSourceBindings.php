<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ada\V20260701\Models\ListDataPermissionCustomerIdentitiesResponseBody\items;

use AlibabaCloud\Dara\Model;

class userSourceBindings extends Model
{
    /**
     * @var string
     */
    public $customerUserId;

    /**
     * @var int
     */
    public $revision;

    /**
     * @var string
     */
    public $userSourceId;

    /**
     * @var string
     */
    public $userSourceName;
    protected $_name = [
        'customerUserId' => 'CustomerUserId',
        'revision' => 'Revision',
        'userSourceId' => 'UserSourceId',
        'userSourceName' => 'UserSourceName',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->customerUserId) {
            $res['CustomerUserId'] = $this->customerUserId;
        }

        if (null !== $this->revision) {
            $res['Revision'] = $this->revision;
        }

        if (null !== $this->userSourceId) {
            $res['UserSourceId'] = $this->userSourceId;
        }

        if (null !== $this->userSourceName) {
            $res['UserSourceName'] = $this->userSourceName;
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
        if (isset($map['CustomerUserId'])) {
            $model->customerUserId = $map['CustomerUserId'];
        }

        if (isset($map['Revision'])) {
            $model->revision = $map['Revision'];
        }

        if (isset($map['UserSourceId'])) {
            $model->userSourceId = $map['UserSourceId'];
        }

        if (isset($map['UserSourceName'])) {
            $model->userSourceName = $map['UserSourceName'];
        }

        return $model;
    }
}
