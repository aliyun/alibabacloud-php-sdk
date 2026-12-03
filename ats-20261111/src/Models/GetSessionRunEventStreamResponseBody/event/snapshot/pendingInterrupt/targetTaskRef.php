<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionRunEventStreamResponseBody\event\snapshot\pendingInterrupt;

use AlibabaCloud\Dara\Model;

class targetTaskRef extends Model
{
    /**
     * @var string
     */
    public $businessTaskId;

    /**
     * @var string
     */
    public $id;

    /**
     * @var string
     */
    public $sessionId;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'businessTaskId' => 'BusinessTaskId',
        'id' => 'Id',
        'sessionId' => 'SessionId',
        'type' => 'Type',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->businessTaskId) {
            $res['BusinessTaskId'] = $this->businessTaskId;
        }

        if (null !== $this->id) {
            $res['Id'] = $this->id;
        }

        if (null !== $this->sessionId) {
            $res['SessionId'] = $this->sessionId;
        }

        if (null !== $this->type) {
            $res['Type'] = $this->type;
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
        if (isset($map['BusinessTaskId'])) {
            $model->businessTaskId = $map['BusinessTaskId'];
        }

        if (isset($map['Id'])) {
            $model->id = $map['Id'];
        }

        if (isset($map['SessionId'])) {
            $model->sessionId = $map['SessionId'];
        }

        if (isset($map['Type'])) {
            $model->type = $map['Type'];
        }

        return $model;
    }
}
