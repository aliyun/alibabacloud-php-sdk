<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataworkspublic\V20240518\Models;

use AlibabaCloud\Dara\Model;

class GetGitRepositoryLogResponseBody extends Model
{
    /**
     * @var string
     */
    public $logContent;

    /**
     * @var int
     */
    public $nextOffset;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var int
     */
    public $totalLength;
    protected $_name = [
        'logContent' => 'LogContent',
        'nextOffset' => 'NextOffset',
        'requestId' => 'RequestId',
        'totalLength' => 'TotalLength',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->logContent) {
            $res['LogContent'] = $this->logContent;
        }

        if (null !== $this->nextOffset) {
            $res['NextOffset'] = $this->nextOffset;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->totalLength) {
            $res['TotalLength'] = $this->totalLength;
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
        if (isset($map['LogContent'])) {
            $model->logContent = $map['LogContent'];
        }

        if (isset($map['NextOffset'])) {
            $model->nextOffset = $map['NextOffset'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['TotalLength'])) {
            $model->totalLength = $map['TotalLength'];
        }

        return $model;
    }
}
