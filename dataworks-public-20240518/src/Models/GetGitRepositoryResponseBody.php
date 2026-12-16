<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataworkspublic\V20240518\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataworkspublic\V20240518\Models\GetGitRepositoryResponseBody\gitRepository;

class GetGitRepositoryResponseBody extends Model
{
    /**
     * @var gitRepository
     */
    public $gitRepository;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'gitRepository' => 'GitRepository',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        if (null !== $this->gitRepository) {
            $this->gitRepository->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->gitRepository) {
            $res['GitRepository'] = null !== $this->gitRepository ? $this->gitRepository->toArray($noStream) : $this->gitRepository;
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
        if (isset($map['GitRepository'])) {
            $model->gitRepository = gitRepository::fromMap($map['GitRepository']);
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        return $model;
    }
}
