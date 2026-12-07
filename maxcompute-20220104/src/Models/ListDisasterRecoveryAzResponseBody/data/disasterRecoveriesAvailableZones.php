<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListDisasterRecoveryAzResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListDisasterRecoveryAzResponseBody\data\disasterRecoveriesAvailableZones\status;

class disasterRecoveriesAvailableZones extends Model
{
    /**
     * @var string
     */
    public $availableZone;

    /**
     * @var int
     */
    public $dataSize;

    /**
     * @var int
     */
    public $id;

    /**
     * @var string
     */
    public $projectName;

    /**
     * @var int
     */
    public $quota;

    /**
     * @var string
     */
    public $quotaName;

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
    public $srcCluster;

    /**
     * @var status
     */
    public $status;

    /**
     * @var int
     */
    public $statusModifiedTime;

    /**
     * @var int
     */
    public $tableCnt;
    protected $_name = [
        'availableZone' => 'availableZone',
        'dataSize' => 'dataSize',
        'id' => 'id',
        'projectName' => 'projectName',
        'quota' => 'quota',
        'quotaName' => 'quotaName',
        'quotaNickname' => 'quotaNickname',
        'region' => 'region',
        'srcCluster' => 'srcCluster',
        'status' => 'status',
        'statusModifiedTime' => 'statusModifiedTime',
        'tableCnt' => 'tableCnt',
    ];

    public function validate()
    {
        if (null !== $this->status) {
            $this->status->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->availableZone) {
            $res['availableZone'] = $this->availableZone;
        }

        if (null !== $this->dataSize) {
            $res['dataSize'] = $this->dataSize;
        }

        if (null !== $this->id) {
            $res['id'] = $this->id;
        }

        if (null !== $this->projectName) {
            $res['projectName'] = $this->projectName;
        }

        if (null !== $this->quota) {
            $res['quota'] = $this->quota;
        }

        if (null !== $this->quotaName) {
            $res['quotaName'] = $this->quotaName;
        }

        if (null !== $this->quotaNickname) {
            $res['quotaNickname'] = $this->quotaNickname;
        }

        if (null !== $this->region) {
            $res['region'] = $this->region;
        }

        if (null !== $this->srcCluster) {
            $res['srcCluster'] = $this->srcCluster;
        }

        if (null !== $this->status) {
            $res['status'] = null !== $this->status ? $this->status->toArray($noStream) : $this->status;
        }

        if (null !== $this->statusModifiedTime) {
            $res['statusModifiedTime'] = $this->statusModifiedTime;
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
        if (isset($map['availableZone'])) {
            $model->availableZone = $map['availableZone'];
        }

        if (isset($map['dataSize'])) {
            $model->dataSize = $map['dataSize'];
        }

        if (isset($map['id'])) {
            $model->id = $map['id'];
        }

        if (isset($map['projectName'])) {
            $model->projectName = $map['projectName'];
        }

        if (isset($map['quota'])) {
            $model->quota = $map['quota'];
        }

        if (isset($map['quotaName'])) {
            $model->quotaName = $map['quotaName'];
        }

        if (isset($map['quotaNickname'])) {
            $model->quotaNickname = $map['quotaNickname'];
        }

        if (isset($map['region'])) {
            $model->region = $map['region'];
        }

        if (isset($map['srcCluster'])) {
            $model->srcCluster = $map['srcCluster'];
        }

        if (isset($map['status'])) {
            $model->status = status::fromMap($map['status']);
        }

        if (isset($map['statusModifiedTime'])) {
            $model->statusModifiedTime = $map['statusModifiedTime'];
        }

        if (isset($map['tableCnt'])) {
            $model->tableCnt = $map['tableCnt'];
        }

        return $model;
    }
}
