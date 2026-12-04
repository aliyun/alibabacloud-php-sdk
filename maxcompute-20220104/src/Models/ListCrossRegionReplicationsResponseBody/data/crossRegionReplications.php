<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListCrossRegionReplicationsResponseBody\data;

use AlibabaCloud\Dara\Model;

class crossRegionReplications extends Model
{
    /**
     * @var string
     */
    public $backupRegion;

    /**
     * @var string
     */
    public $createTime;

    /**
     * @var int
     */
    public $id;

    /**
     * @var string
     */
    public $lastBackupTime;

    /**
     * @var string
     */
    public $projectName;

    /**
     * @var string
     */
    public $region;

    /**
     * @var int
     */
    public $repFlowDataSize;

    /**
     * @var int
     */
    public $replicatedDataSize;

    /**
     * @var int
     */
    public $totalDataSize;

    /**
     * @var int
     */
    public $totalRepDataSize;
    protected $_name = [
        'backupRegion' => 'backupRegion',
        'createTime' => 'createTime',
        'id' => 'id',
        'lastBackupTime' => 'lastBackupTime',
        'projectName' => 'projectName',
        'region' => 'region',
        'repFlowDataSize' => 'repFlowDataSize',
        'replicatedDataSize' => 'replicatedDataSize',
        'totalDataSize' => 'totalDataSize',
        'totalRepDataSize' => 'totalRepDataSize',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->backupRegion) {
            $res['backupRegion'] = $this->backupRegion;
        }

        if (null !== $this->createTime) {
            $res['createTime'] = $this->createTime;
        }

        if (null !== $this->id) {
            $res['id'] = $this->id;
        }

        if (null !== $this->lastBackupTime) {
            $res['lastBackupTime'] = $this->lastBackupTime;
        }

        if (null !== $this->projectName) {
            $res['projectName'] = $this->projectName;
        }

        if (null !== $this->region) {
            $res['region'] = $this->region;
        }

        if (null !== $this->repFlowDataSize) {
            $res['repFlowDataSize'] = $this->repFlowDataSize;
        }

        if (null !== $this->replicatedDataSize) {
            $res['replicatedDataSize'] = $this->replicatedDataSize;
        }

        if (null !== $this->totalDataSize) {
            $res['totalDataSize'] = $this->totalDataSize;
        }

        if (null !== $this->totalRepDataSize) {
            $res['totalRepDataSize'] = $this->totalRepDataSize;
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
        if (isset($map['backupRegion'])) {
            $model->backupRegion = $map['backupRegion'];
        }

        if (isset($map['createTime'])) {
            $model->createTime = $map['createTime'];
        }

        if (isset($map['id'])) {
            $model->id = $map['id'];
        }

        if (isset($map['lastBackupTime'])) {
            $model->lastBackupTime = $map['lastBackupTime'];
        }

        if (isset($map['projectName'])) {
            $model->projectName = $map['projectName'];
        }

        if (isset($map['region'])) {
            $model->region = $map['region'];
        }

        if (isset($map['repFlowDataSize'])) {
            $model->repFlowDataSize = $map['repFlowDataSize'];
        }

        if (isset($map['replicatedDataSize'])) {
            $model->replicatedDataSize = $map['replicatedDataSize'];
        }

        if (isset($map['totalDataSize'])) {
            $model->totalDataSize = $map['totalDataSize'];
        }

        if (isset($map['totalRepDataSize'])) {
            $model->totalRepDataSize = $map['totalRepDataSize'];
        }

        return $model;
    }
}
