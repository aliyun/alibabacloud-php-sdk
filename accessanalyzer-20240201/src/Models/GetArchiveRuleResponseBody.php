<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetArchiveRuleResponseBody\archiveRule;

class GetArchiveRuleResponseBody extends Model
{
    /**
     * @var archiveRule
     */
    public $archiveRule;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'archiveRule' => 'ArchiveRule',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        if (null !== $this->archiveRule) {
            $this->archiveRule->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->archiveRule) {
            $res['ArchiveRule'] = null !== $this->archiveRule ? $this->archiveRule->toArray($noStream) : $this->archiveRule;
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
        if (isset($map['ArchiveRule'])) {
            $model->archiveRule = archiveRule::fromMap($map['ArchiveRule']);
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        return $model;
    }
}
