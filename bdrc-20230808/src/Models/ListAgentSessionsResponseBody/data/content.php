<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\BDRC\V20230808\Models\ListAgentSessionsResponseBody\data;

use AlibabaCloud\Dara\Model;

class content extends Model
{
    /**
     * @var int
     */
    public $archivedTime;

    /**
     * @var int
     */
    public $createdTime;

    /**
     * @var int
     */
    public $lastMessageTime;

    /**
     * @var string
     */
    public $sessionId;

    /**
     * @var string
     */
    public $title;
    protected $_name = [
        'archivedTime' => 'ArchivedTime',
        'createdTime' => 'CreatedTime',
        'lastMessageTime' => 'LastMessageTime',
        'sessionId' => 'SessionId',
        'title' => 'Title',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->archivedTime) {
            $res['ArchivedTime'] = $this->archivedTime;
        }

        if (null !== $this->createdTime) {
            $res['CreatedTime'] = $this->createdTime;
        }

        if (null !== $this->lastMessageTime) {
            $res['LastMessageTime'] = $this->lastMessageTime;
        }

        if (null !== $this->sessionId) {
            $res['SessionId'] = $this->sessionId;
        }

        if (null !== $this->title) {
            $res['Title'] = $this->title;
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
        if (isset($map['ArchivedTime'])) {
            $model->archivedTime = $map['ArchivedTime'];
        }

        if (isset($map['CreatedTime'])) {
            $model->createdTime = $map['CreatedTime'];
        }

        if (isset($map['LastMessageTime'])) {
            $model->lastMessageTime = $map['LastMessageTime'];
        }

        if (isset($map['SessionId'])) {
            $model->sessionId = $map['SessionId'];
        }

        if (isset($map['Title'])) {
            $model->title = $map['Title'];
        }

        return $model;
    }
}
