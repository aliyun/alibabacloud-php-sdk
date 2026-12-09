<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models\RefreshAssetsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sas\V20181203\Models\RefreshAssetsResponseBody\task\shards;

class task extends Model
{
    /**
     * @var string
     */
    public $clientToken;

    /**
     * @var int
     */
    public $executionAttempt;

    /**
     * @var string
     */
    public $scopeDigest;

    /**
     * @var shards[]
     */
    public $shards;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $taskId;

    /**
     * @var int
     */
    public $vendor;
    protected $_name = [
        'clientToken' => 'ClientToken',
        'executionAttempt' => 'ExecutionAttempt',
        'scopeDigest' => 'ScopeDigest',
        'shards' => 'Shards',
        'status' => 'Status',
        'taskId' => 'TaskId',
        'vendor' => 'Vendor',
    ];

    public function validate()
    {
        if (\is_array($this->shards)) {
            Model::validateArray($this->shards);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->clientToken) {
            $res['ClientToken'] = $this->clientToken;
        }

        if (null !== $this->executionAttempt) {
            $res['ExecutionAttempt'] = $this->executionAttempt;
        }

        if (null !== $this->scopeDigest) {
            $res['ScopeDigest'] = $this->scopeDigest;
        }

        if (null !== $this->shards) {
            if (\is_array($this->shards)) {
                $res['Shards'] = [];
                $n1 = 0;
                foreach ($this->shards as $item1) {
                    $res['Shards'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->taskId) {
            $res['TaskId'] = $this->taskId;
        }

        if (null !== $this->vendor) {
            $res['Vendor'] = $this->vendor;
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
        if (isset($map['ClientToken'])) {
            $model->clientToken = $map['ClientToken'];
        }

        if (isset($map['ExecutionAttempt'])) {
            $model->executionAttempt = $map['ExecutionAttempt'];
        }

        if (isset($map['ScopeDigest'])) {
            $model->scopeDigest = $map['ScopeDigest'];
        }

        if (isset($map['Shards'])) {
            if (!empty($map['Shards'])) {
                $model->shards = [];
                $n1 = 0;
                foreach ($map['Shards'] as $item1) {
                    $model->shards[$n1] = shards::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['TaskId'])) {
            $model->taskId = $map['TaskId'];
        }

        if (isset($map['Vendor'])) {
            $model->vendor = $map['Vendor'];
        }

        return $model;
    }
}
