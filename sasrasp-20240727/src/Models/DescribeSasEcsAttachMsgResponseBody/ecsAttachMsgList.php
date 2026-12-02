<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\SasRasp\V20240727\Models\DescribeSasEcsAttachMsgResponseBody;

use AlibabaCloud\Dara\Model;

class ecsAttachMsgList extends Model
{
    /**
     * @var int
     */
    public $attachState;

    /**
     * @var int
     */
    public $attachTime;

    /**
     * @var string
     */
    public $cmdLine;

    /**
     * @var string
     */
    public $errorMsg;

    /**
     * @var int
     */
    public $pid;

    /**
     * @var string
     */
    public $rawMessage;
    protected $_name = [
        'attachState' => 'AttachState',
        'attachTime' => 'AttachTime',
        'cmdLine' => 'CmdLine',
        'errorMsg' => 'ErrorMsg',
        'pid' => 'Pid',
        'rawMessage' => 'RawMessage',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->attachState) {
            $res['AttachState'] = $this->attachState;
        }

        if (null !== $this->attachTime) {
            $res['AttachTime'] = $this->attachTime;
        }

        if (null !== $this->cmdLine) {
            $res['CmdLine'] = $this->cmdLine;
        }

        if (null !== $this->errorMsg) {
            $res['ErrorMsg'] = $this->errorMsg;
        }

        if (null !== $this->pid) {
            $res['Pid'] = $this->pid;
        }

        if (null !== $this->rawMessage) {
            $res['RawMessage'] = $this->rawMessage;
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
        if (isset($map['AttachState'])) {
            $model->attachState = $map['AttachState'];
        }

        if (isset($map['AttachTime'])) {
            $model->attachTime = $map['AttachTime'];
        }

        if (isset($map['CmdLine'])) {
            $model->cmdLine = $map['CmdLine'];
        }

        if (isset($map['ErrorMsg'])) {
            $model->errorMsg = $map['ErrorMsg'];
        }

        if (isset($map['Pid'])) {
            $model->pid = $map['Pid'];
        }

        if (isset($map['RawMessage'])) {
            $model->rawMessage = $map['RawMessage'];
        }

        return $model;
    }
}
