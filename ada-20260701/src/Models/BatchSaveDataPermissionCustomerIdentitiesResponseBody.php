<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ada\V20260701\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Ada\V20260701\Models\BatchSaveDataPermissionCustomerIdentitiesResponseBody\syncResult;

class BatchSaveDataPermissionCustomerIdentitiesResponseBody extends Model
{
    /**
     * @var int
     */
    public $clearedCount;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var bool
     */
    public $success;

    /**
     * @var syncResult
     */
    public $syncResult;

    /**
     * @var int
     */
    public $unchangedCount;

    /**
     * @var int
     */
    public $updatedCount;
    protected $_name = [
        'clearedCount' => 'ClearedCount',
        'requestId' => 'RequestId',
        'success' => 'Success',
        'syncResult' => 'SyncResult',
        'unchangedCount' => 'UnchangedCount',
        'updatedCount' => 'UpdatedCount',
    ];

    public function validate()
    {
        if (null !== $this->syncResult) {
            $this->syncResult->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->clearedCount) {
            $res['ClearedCount'] = $this->clearedCount;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->success) {
            $res['Success'] = $this->success;
        }

        if (null !== $this->syncResult) {
            $res['SyncResult'] = null !== $this->syncResult ? $this->syncResult->toArray($noStream) : $this->syncResult;
        }

        if (null !== $this->unchangedCount) {
            $res['UnchangedCount'] = $this->unchangedCount;
        }

        if (null !== $this->updatedCount) {
            $res['UpdatedCount'] = $this->updatedCount;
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
        if (isset($map['ClearedCount'])) {
            $model->clearedCount = $map['ClearedCount'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['Success'])) {
            $model->success = $map['Success'];
        }

        if (isset($map['SyncResult'])) {
            $model->syncResult = syncResult::fromMap($map['SyncResult']);
        }

        if (isset($map['UnchangedCount'])) {
            $model->unchangedCount = $map['UnchangedCount'];
        }

        if (isset($map['UpdatedCount'])) {
            $model->updatedCount = $map['UpdatedCount'];
        }

        return $model;
    }
}
