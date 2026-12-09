<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models\RefreshAssetsResponseBody\task;

use AlibabaCloud\Dara\Model;

class shards extends Model
{
    /**
     * @var int
     */
    public $executionAttempt;

    /**
     * @var string
     */
    public $failureCode;

    /**
     * @var string
     */
    public $failureMessage;

    /**
     * @var string
     */
    public $providerAccountId;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $shardId;

    /**
     * @var string
     */
    public $stage;

    /**
     * @var string
     */
    public $status;
    protected $_name = [
        'executionAttempt' => 'ExecutionAttempt',
        'failureCode' => 'FailureCode',
        'failureMessage' => 'FailureMessage',
        'providerAccountId' => 'ProviderAccountId',
        'regionId' => 'RegionId',
        'shardId' => 'ShardId',
        'stage' => 'Stage',
        'status' => 'Status',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->executionAttempt) {
            $res['ExecutionAttempt'] = $this->executionAttempt;
        }

        if (null !== $this->failureCode) {
            $res['FailureCode'] = $this->failureCode;
        }

        if (null !== $this->failureMessage) {
            $res['FailureMessage'] = $this->failureMessage;
        }

        if (null !== $this->providerAccountId) {
            $res['ProviderAccountId'] = $this->providerAccountId;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->shardId) {
            $res['ShardId'] = $this->shardId;
        }

        if (null !== $this->stage) {
            $res['Stage'] = $this->stage;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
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
        if (isset($map['ExecutionAttempt'])) {
            $model->executionAttempt = $map['ExecutionAttempt'];
        }

        if (isset($map['FailureCode'])) {
            $model->failureCode = $map['FailureCode'];
        }

        if (isset($map['FailureMessage'])) {
            $model->failureMessage = $map['FailureMessage'];
        }

        if (isset($map['ProviderAccountId'])) {
            $model->providerAccountId = $map['ProviderAccountId'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['ShardId'])) {
            $model->shardId = $map['ShardId'];
        }

        if (isset($map['Stage'])) {
            $model->stage = $map['Stage'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        return $model;
    }
}
