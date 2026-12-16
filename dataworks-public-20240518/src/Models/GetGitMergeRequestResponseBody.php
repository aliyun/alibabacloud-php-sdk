<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataworkspublic\V20240518\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataworkspublic\V20240518\Models\GetGitMergeRequestResponseBody\gitMergeRequest;

class GetGitMergeRequestResponseBody extends Model
{
    /**
     * @var gitMergeRequest
     */
    public $gitMergeRequest;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'gitMergeRequest' => 'GitMergeRequest',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        if (null !== $this->gitMergeRequest) {
            $this->gitMergeRequest->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->gitMergeRequest) {
            $res['GitMergeRequest'] = null !== $this->gitMergeRequest ? $this->gitMergeRequest->toArray($noStream) : $this->gitMergeRequest;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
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
        if (isset($map['GitMergeRequest'])) {
            $model->gitMergeRequest = gitMergeRequest::fromMap($map['GitMergeRequest']);
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        return $model;
    }
}
