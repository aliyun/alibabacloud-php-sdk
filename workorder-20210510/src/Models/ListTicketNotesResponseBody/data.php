<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Workorder\V20210510\Models\ListTicketNotesResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Workorder\V20210510\Models\ListTicketNotesResponseBody\data\dataInfo;
use AlibabaCloud\SDK\Workorder\V20210510\Models\ListTicketNotesResponseBody\data\userInfo;

class data extends Model
{
    /**
     * @var int
     */
    public $createTime;

    /**
     * @var dataInfo
     */
    public $dataInfo;

    /**
     * @var int
     */
    public $dialogId;

    /**
     * @var int
     */
    public $status;

    /**
     * @var string
     */
    public $tip;

    /**
     * @var int
     */
    public $type;

    /**
     * @var userInfo
     */
    public $userInfo;
    protected $_name = [
        'createTime' => 'CreateTime',
        'dataInfo' => 'DataInfo',
        'dialogId' => 'DialogId',
        'status' => 'Status',
        'tip' => 'Tip',
        'type' => 'Type',
        'userInfo' => 'UserInfo',
    ];

    public function validate()
    {
        if (null !== $this->dataInfo) {
            $this->dataInfo->validate();
        }
        if (null !== $this->userInfo) {
            $this->userInfo->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->createTime) {
            $res['CreateTime'] = $this->createTime;
        }

        if (null !== $this->dataInfo) {
            $res['DataInfo'] = null !== $this->dataInfo ? $this->dataInfo->toArray($noStream) : $this->dataInfo;
        }

        if (null !== $this->dialogId) {
            $res['DialogId'] = $this->dialogId;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->tip) {
            $res['Tip'] = $this->tip;
        }

        if (null !== $this->type) {
            $res['Type'] = $this->type;
        }

        if (null !== $this->userInfo) {
            $res['UserInfo'] = null !== $this->userInfo ? $this->userInfo->toArray($noStream) : $this->userInfo;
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
        if (isset($map['CreateTime'])) {
            $model->createTime = $map['CreateTime'];
        }

        if (isset($map['DataInfo'])) {
            $model->dataInfo = dataInfo::fromMap($map['DataInfo']);
        }

        if (isset($map['DialogId'])) {
            $model->dialogId = $map['DialogId'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['Tip'])) {
            $model->tip = $map['Tip'];
        }

        if (isset($map['Type'])) {
            $model->type = $map['Type'];
        }

        if (isset($map['UserInfo'])) {
            $model->userInfo = userInfo::fromMap($map['UserInfo']);
        }

        return $model;
    }
}
