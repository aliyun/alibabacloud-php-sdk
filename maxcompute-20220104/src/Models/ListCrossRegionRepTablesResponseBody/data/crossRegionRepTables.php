<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListCrossRegionRepTablesResponseBody\data;

use AlibabaCloud\Dara\Model;

class crossRegionRepTables extends Model
{
    /**
     * @var string
     */
    public $backupDataVersionTime;

    /**
     * @var int
     */
    public $consistentPartitionCnt;

    /**
     * @var int
     */
    public $delay;

    /**
     * @var bool
     */
    public $isConsistent;

    /**
     * @var bool
     */
    public $isPartitioned;

    /**
     * @var int
     */
    public $partitionCnt;

    /**
     * @var string
     */
    public $primaryDataVersionTime;

    /**
     * @var string
     */
    public $projectName;

    /**
     * @var string
     */
    public $schemaName;

    /**
     * @var string
     */
    public $tableId;

    /**
     * @var string
     */
    public $tableName;
    protected $_name = [
        'backupDataVersionTime' => 'backupDataVersionTime',
        'consistentPartitionCnt' => 'consistentPartitionCnt',
        'delay' => 'delay',
        'isConsistent' => 'isConsistent',
        'isPartitioned' => 'isPartitioned',
        'partitionCnt' => 'partitionCnt',
        'primaryDataVersionTime' => 'primaryDataVersionTime',
        'projectName' => 'projectName',
        'schemaName' => 'schemaName',
        'tableId' => 'tableId',
        'tableName' => 'tableName',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->backupDataVersionTime) {
            $res['backupDataVersionTime'] = $this->backupDataVersionTime;
        }

        if (null !== $this->consistentPartitionCnt) {
            $res['consistentPartitionCnt'] = $this->consistentPartitionCnt;
        }

        if (null !== $this->delay) {
            $res['delay'] = $this->delay;
        }

        if (null !== $this->isConsistent) {
            $res['isConsistent'] = $this->isConsistent;
        }

        if (null !== $this->isPartitioned) {
            $res['isPartitioned'] = $this->isPartitioned;
        }

        if (null !== $this->partitionCnt) {
            $res['partitionCnt'] = $this->partitionCnt;
        }

        if (null !== $this->primaryDataVersionTime) {
            $res['primaryDataVersionTime'] = $this->primaryDataVersionTime;
        }

        if (null !== $this->projectName) {
            $res['projectName'] = $this->projectName;
        }

        if (null !== $this->schemaName) {
            $res['schemaName'] = $this->schemaName;
        }

        if (null !== $this->tableId) {
            $res['tableId'] = $this->tableId;
        }

        if (null !== $this->tableName) {
            $res['tableName'] = $this->tableName;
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
        if (isset($map['backupDataVersionTime'])) {
            $model->backupDataVersionTime = $map['backupDataVersionTime'];
        }

        if (isset($map['consistentPartitionCnt'])) {
            $model->consistentPartitionCnt = $map['consistentPartitionCnt'];
        }

        if (isset($map['delay'])) {
            $model->delay = $map['delay'];
        }

        if (isset($map['isConsistent'])) {
            $model->isConsistent = $map['isConsistent'];
        }

        if (isset($map['isPartitioned'])) {
            $model->isPartitioned = $map['isPartitioned'];
        }

        if (isset($map['partitionCnt'])) {
            $model->partitionCnt = $map['partitionCnt'];
        }

        if (isset($map['primaryDataVersionTime'])) {
            $model->primaryDataVersionTime = $map['primaryDataVersionTime'];
        }

        if (isset($map['projectName'])) {
            $model->projectName = $map['projectName'];
        }

        if (isset($map['schemaName'])) {
            $model->schemaName = $map['schemaName'];
        }

        if (isset($map['tableId'])) {
            $model->tableId = $map['tableId'];
        }

        if (isset($map['tableName'])) {
            $model->tableName = $map['tableName'];
        }

        return $model;
    }
}
