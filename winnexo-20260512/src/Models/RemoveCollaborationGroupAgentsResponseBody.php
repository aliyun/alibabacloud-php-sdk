<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models;

use AlibabaCloud\Dara\Model;

class RemoveCollaborationGroupAgentsResponseBody extends Model
{
    /**
     * @var int
     */
    public $affectedCount;

    /**
     * @var string
     */
    public $code;

    /**
     * @var string
     */
    public $collaborationGroupId;

    /**
     * @var string
     */
    public $message;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var int
     */
    public $version;
    protected $_name = [
        'affectedCount' => 'affectedCount',
        'code' => 'code',
        'collaborationGroupId' => 'collaborationGroupId',
        'message' => 'message',
        'requestId' => 'requestId',
        'version' => 'version',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->affectedCount) {
            $res['affectedCount'] = $this->affectedCount;
        }

        if (null !== $this->code) {
            $res['code'] = $this->code;
        }

        if (null !== $this->collaborationGroupId) {
            $res['collaborationGroupId'] = $this->collaborationGroupId;
        }

        if (null !== $this->message) {
            $res['message'] = $this->message;
        }

        if (null !== $this->requestId) {
            $res['requestId'] = $this->requestId;
        }

        if (null !== $this->version) {
            $res['version'] = $this->version;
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
        if (isset($map['affectedCount'])) {
            $model->affectedCount = $map['affectedCount'];
        }

        if (isset($map['code'])) {
            $model->code = $map['code'];
        }

        if (isset($map['collaborationGroupId'])) {
            $model->collaborationGroupId = $map['collaborationGroupId'];
        }

        if (isset($map['message'])) {
            $model->message = $map['message'];
        }

        if (isset($map['requestId'])) {
            $model->requestId = $map['requestId'];
        }

        if (isset($map['version'])) {
            $model->version = $map['version'];
        }

        return $model;
    }
}
