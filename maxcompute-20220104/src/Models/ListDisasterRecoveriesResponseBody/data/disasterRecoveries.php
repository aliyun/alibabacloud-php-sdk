<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListDisasterRecoveriesResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\DataDisasterRecoveriesAzStatusDetailValue;

class disasterRecoveries extends Model
{
    /**
     * @var DataDisasterRecoveriesAzStatusDetailValue[]
     */
    public $azStatusDetail;

    /**
     * @var string
     */
    public $createTime;

    /**
     * @var int
     */
    public $dataSize;

    /**
     * @var int
     */
    public $drCreateTime;

    /**
     * @var string
     */
    public $drStatus;

    /**
     * @var int
     */
    public $id;

    /**
     * @var bool
     */
    public $isComputeDr;

    /**
     * @var bool
     */
    public $isResourceDr;

    /**
     * @var int
     */
    public $lastSwitchTime;

    /**
     * @var string
     */
    public $projectName;

    /**
     * @var string
     */
    public $quotaNickname;

    /**
     * @var string
     */
    public $region;

    /**
     * @var string
     */
    public $status;

    /**
     * @var int
     */
    public $tableCnt;
    protected $_name = [
        'azStatusDetail' => 'azStatusDetail',
        'createTime' => 'createTime',
        'dataSize' => 'dataSize',
        'drCreateTime' => 'drCreateTime',
        'drStatus' => 'drStatus',
        'id' => 'id',
        'isComputeDr' => 'isComputeDr',
        'isResourceDr' => 'isResourceDr',
        'lastSwitchTime' => 'lastSwitchTime',
        'projectName' => 'projectName',
        'quotaNickname' => 'quotaNickname',
        'region' => 'region',
        'status' => 'status',
        'tableCnt' => 'tableCnt',
    ];

    public function validate()
    {
        if (\is_array($this->azStatusDetail)) {
            Model::validateArray($this->azStatusDetail);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->azStatusDetail) {
            if (\is_array($this->azStatusDetail)) {
                $res['azStatusDetail'] = [];
                foreach ($this->azStatusDetail as $key1 => $value1) {
                    $res['azStatusDetail'][$key1] = null !== $value1 ? $value1->toArray($noStream) : $value1;
                }
            }
        }

        if (null !== $this->createTime) {
            $res['createTime'] = $this->createTime;
        }

        if (null !== $this->dataSize) {
            $res['dataSize'] = $this->dataSize;
        }

        if (null !== $this->drCreateTime) {
            $res['drCreateTime'] = $this->drCreateTime;
        }

        if (null !== $this->drStatus) {
            $res['drStatus'] = $this->drStatus;
        }

        if (null !== $this->id) {
            $res['id'] = $this->id;
        }

        if (null !== $this->isComputeDr) {
            $res['isComputeDr'] = $this->isComputeDr;
        }

        if (null !== $this->isResourceDr) {
            $res['isResourceDr'] = $this->isResourceDr;
        }

        if (null !== $this->lastSwitchTime) {
            $res['lastSwitchTime'] = $this->lastSwitchTime;
        }

        if (null !== $this->projectName) {
            $res['projectName'] = $this->projectName;
        }

        if (null !== $this->quotaNickname) {
            $res['quotaNickname'] = $this->quotaNickname;
        }

        if (null !== $this->region) {
            $res['region'] = $this->region;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->tableCnt) {
            $res['tableCnt'] = $this->tableCnt;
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
        if (isset($map['azStatusDetail'])) {
            if (!empty($map['azStatusDetail'])) {
                $model->azStatusDetail = [];
                foreach ($map['azStatusDetail'] as $key1 => $value1) {
                    $model->azStatusDetail[$key1] = DataDisasterRecoveriesAzStatusDetailValue::fromMap($value1);
                }
            }
        }

        if (isset($map['createTime'])) {
            $model->createTime = $map['createTime'];
        }

        if (isset($map['dataSize'])) {
            $model->dataSize = $map['dataSize'];
        }

        if (isset($map['drCreateTime'])) {
            $model->drCreateTime = $map['drCreateTime'];
        }

        if (isset($map['drStatus'])) {
            $model->drStatus = $map['drStatus'];
        }

        if (isset($map['id'])) {
            $model->id = $map['id'];
        }

        if (isset($map['isComputeDr'])) {
            $model->isComputeDr = $map['isComputeDr'];
        }

        if (isset($map['isResourceDr'])) {
            $model->isResourceDr = $map['isResourceDr'];
        }

        if (isset($map['lastSwitchTime'])) {
            $model->lastSwitchTime = $map['lastSwitchTime'];
        }

        if (isset($map['projectName'])) {
            $model->projectName = $map['projectName'];
        }

        if (isset($map['quotaNickname'])) {
            $model->quotaNickname = $map['quotaNickname'];
        }

        if (isset($map['region'])) {
            $model->region = $map['region'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['tableCnt'])) {
            $model->tableCnt = $map['tableCnt'];
        }

        return $model;
    }
}
