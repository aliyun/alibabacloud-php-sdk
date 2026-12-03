<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ververica\V20220718\Models\FetchGitResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var bool
     */
    public $fetchSuccess;

    /**
     * @var string
     */
    public $latestCommitId;

    /**
     * @var string
     */
    public $message;

    /**
     * @var bool
     */
    public $remoteHasUpdated;
    protected $_name = [
        'fetchSuccess' => 'fetchSuccess',
        'latestCommitId' => 'latestCommitId',
        'message' => 'message',
        'remoteHasUpdated' => 'remoteHasUpdated',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->fetchSuccess) {
            $res['fetchSuccess'] = $this->fetchSuccess;
        }

        if (null !== $this->latestCommitId) {
            $res['latestCommitId'] = $this->latestCommitId;
        }

        if (null !== $this->message) {
            $res['message'] = $this->message;
        }

        if (null !== $this->remoteHasUpdated) {
            $res['remoteHasUpdated'] = $this->remoteHasUpdated;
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
        if (isset($map['fetchSuccess'])) {
            $model->fetchSuccess = $map['fetchSuccess'];
        }

        if (isset($map['latestCommitId'])) {
            $model->latestCommitId = $map['latestCommitId'];
        }

        if (isset($map['message'])) {
            $model->message = $map['message'];
        }

        if (isset($map['remoteHasUpdated'])) {
            $model->remoteHasUpdated = $map['remoteHasUpdated'];
        }

        return $model;
    }
}
