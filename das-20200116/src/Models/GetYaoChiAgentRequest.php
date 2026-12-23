<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\DAS\V20200116\Models;

use AlibabaCloud\Dara\Model;

class GetYaoChiAgentRequest extends Model
{
    /**
     * @var string
     */
    public $extraInfo;

    /**
     * @var string
     */
    public $imageKeys;

    /**
     * @var int
     */
    public $lastEventId;

    /**
     * @var string
     */
    public $messages;

    /**
     * @var string
     */
    public $protocol;

    /**
     * @var string
     */
    public $query;

    /**
     * @var string
     */
    public $resume;

    /**
     * @var string
     */
    public $sessionId;

    /**
     * @var string
     */
    public $source;
    protected $_name = [
        'extraInfo' => 'ExtraInfo',
        'imageKeys' => 'ImageKeys',
        'lastEventId' => 'LastEventId',
        'messages' => 'Messages',
        'protocol' => 'Protocol',
        'query' => 'Query',
        'resume' => 'Resume',
        'sessionId' => 'SessionId',
        'source' => 'Source',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->extraInfo) {
            $res['ExtraInfo'] = $this->extraInfo;
        }

        if (null !== $this->imageKeys) {
            $res['ImageKeys'] = $this->imageKeys;
        }

        if (null !== $this->lastEventId) {
            $res['LastEventId'] = $this->lastEventId;
        }

        if (null !== $this->messages) {
            $res['Messages'] = $this->messages;
        }

        if (null !== $this->protocol) {
            $res['Protocol'] = $this->protocol;
        }

        if (null !== $this->query) {
            $res['Query'] = $this->query;
        }

        if (null !== $this->resume) {
            $res['Resume'] = $this->resume;
        }

        if (null !== $this->sessionId) {
            $res['SessionId'] = $this->sessionId;
        }

        if (null !== $this->source) {
            $res['Source'] = $this->source;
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
        if (isset($map['ExtraInfo'])) {
            $model->extraInfo = $map['ExtraInfo'];
        }

        if (isset($map['ImageKeys'])) {
            $model->imageKeys = $map['ImageKeys'];
        }

        if (isset($map['LastEventId'])) {
            $model->lastEventId = $map['LastEventId'];
        }

        if (isset($map['Messages'])) {
            $model->messages = $map['Messages'];
        }

        if (isset($map['Protocol'])) {
            $model->protocol = $map['Protocol'];
        }

        if (isset($map['Query'])) {
            $model->query = $map['Query'];
        }

        if (isset($map['Resume'])) {
            $model->resume = $map['Resume'];
        }

        if (isset($map['SessionId'])) {
            $model->sessionId = $map['SessionId'];
        }

        if (isset($map['Source'])) {
            $model->source = $map['Source'];
        }

        return $model;
    }
}
