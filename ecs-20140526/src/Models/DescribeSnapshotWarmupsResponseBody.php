<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ecs\V20140526\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Ecs\V20140526\Models\DescribeSnapshotWarmupsResponseBody\snapshotWarmups;

class DescribeSnapshotWarmupsResponseBody extends Model
{
    /**
     * @var int
     */
    public $maxResults;

    /**
     * @var string
     */
    public $nextToken;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var snapshotWarmups[]
     */
    public $snapshotWarmups;
    protected $_name = [
        'maxResults' => 'MaxResults',
        'nextToken' => 'NextToken',
        'requestId' => 'RequestId',
        'snapshotWarmups' => 'SnapshotWarmups',
    ];

    public function validate()
    {
        if (\is_array($this->snapshotWarmups)) {
            Model::validateArray($this->snapshotWarmups);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->maxResults) {
            $res['MaxResults'] = $this->maxResults;
        }

        if (null !== $this->nextToken) {
            $res['NextToken'] = $this->nextToken;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->snapshotWarmups) {
            if (\is_array($this->snapshotWarmups)) {
                $res['SnapshotWarmups'] = [];
                $n1 = 0;
                foreach ($this->snapshotWarmups as $item1) {
                    $res['SnapshotWarmups'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['MaxResults'])) {
            $model->maxResults = $map['MaxResults'];
        }

        if (isset($map['NextToken'])) {
            $model->nextToken = $map['NextToken'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['SnapshotWarmups'])) {
            if (!empty($map['SnapshotWarmups'])) {
                $model->snapshotWarmups = [];
                $n1 = 0;
                foreach ($map['SnapshotWarmups'] as $item1) {
                    $model->snapshotWarmups[$n1] = snapshotWarmups::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
