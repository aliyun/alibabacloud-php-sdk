<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ada\V20260701\Models;

use AlibabaCloud\Dara\Model;

class ReplaceDataPermissionUserGranularityRowsResponseBody extends Model
{
    /**
     * @var int
     */
    public $addedCount;

    /**
     * @var int
     */
    public $currentRowCount;

    /**
     * @var string
     */
    public $customerUserId;

    /**
     * @var string
     */
    public $granularityId;

    /**
     * @var int
     */
    public $previousRowCount;

    /**
     * @var int
     */
    public $removedCount;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var bool
     */
    public $success;
    protected $_name = [
        'addedCount' => 'AddedCount',
        'currentRowCount' => 'CurrentRowCount',
        'customerUserId' => 'CustomerUserId',
        'granularityId' => 'GranularityId',
        'previousRowCount' => 'PreviousRowCount',
        'removedCount' => 'RemovedCount',
        'requestId' => 'RequestId',
        'success' => 'Success',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->addedCount) {
            $res['AddedCount'] = $this->addedCount;
        }

        if (null !== $this->currentRowCount) {
            $res['CurrentRowCount'] = $this->currentRowCount;
        }

        if (null !== $this->customerUserId) {
            $res['CustomerUserId'] = $this->customerUserId;
        }

        if (null !== $this->granularityId) {
            $res['GranularityId'] = $this->granularityId;
        }

        if (null !== $this->previousRowCount) {
            $res['PreviousRowCount'] = $this->previousRowCount;
        }

        if (null !== $this->removedCount) {
            $res['RemovedCount'] = $this->removedCount;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->success) {
            $res['Success'] = $this->success;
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
        if (isset($map['AddedCount'])) {
            $model->addedCount = $map['AddedCount'];
        }

        if (isset($map['CurrentRowCount'])) {
            $model->currentRowCount = $map['CurrentRowCount'];
        }

        if (isset($map['CustomerUserId'])) {
            $model->customerUserId = $map['CustomerUserId'];
        }

        if (isset($map['GranularityId'])) {
            $model->granularityId = $map['GranularityId'];
        }

        if (isset($map['PreviousRowCount'])) {
            $model->previousRowCount = $map['PreviousRowCount'];
        }

        if (isset($map['RemovedCount'])) {
            $model->removedCount = $map['RemovedCount'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['Success'])) {
            $model->success = $map['Success'];
        }

        return $model;
    }
}
