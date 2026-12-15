<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\ListArchiveRulesResponseBody\archiveRules;

class ListArchiveRulesResponseBody extends Model
{
    /**
     * @var archiveRules[]
     */
    public $archiveRules;

    /**
     * @var string
     */
    public $nextToken;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'archiveRules' => 'ArchiveRules',
        'nextToken' => 'NextToken',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        if (\is_array($this->archiveRules)) {
            Model::validateArray($this->archiveRules);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->archiveRules) {
            if (\is_array($this->archiveRules)) {
                $res['ArchiveRules'] = [];
                $n1 = 0;
                foreach ($this->archiveRules as $item1) {
                    $res['ArchiveRules'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->nextToken) {
            $res['NextToken'] = $this->nextToken;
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
        if (isset($map['ArchiveRules'])) {
            if (!empty($map['ArchiveRules'])) {
                $model->archiveRules = [];
                $n1 = 0;
                foreach ($map['ArchiveRules'] as $item1) {
                    $model->archiveRules[$n1] = archiveRules::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['NextToken'])) {
            $model->nextToken = $map['NextToken'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        return $model;
    }
}
