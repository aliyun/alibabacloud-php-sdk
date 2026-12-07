<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListDisasterRecoveryPartitionsResponseBody\data;

use AlibabaCloud\Dara\Model;

class disasterRecoveriesPartitions extends Model
{
    /**
     * @var float[]
     */
    public $azStatus;

    /**
     * @var int
     */
    public $dataSize;

    /**
     * @var int
     */
    public $id;

    /**
     * @var int
     */
    public $lastModifiedTime;

    /**
     * @var string
     */
    public $partitionName;

    /**
     * @var string
     */
    public $projectName;

    /**
     * @var string
     */
    public $region;

    /**
     * @var string
     */
    public $schemaName;

    /**
     * @var string
     */
    public $tableName;
    protected $_name = [
        'azStatus' => 'azStatus',
        'dataSize' => 'dataSize',
        'id' => 'id',
        'lastModifiedTime' => 'lastModifiedTime',
        'partitionName' => 'partitionName',
        'projectName' => 'projectName',
        'region' => 'region',
        'schemaName' => 'schemaName',
        'tableName' => 'tableName',
    ];

    public function validate()
    {
        if (\is_array($this->azStatus)) {
            Model::validateArray($this->azStatus);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->azStatus) {
            if (\is_array($this->azStatus)) {
                $res['azStatus'] = [];
                foreach ($this->azStatus as $key1 => $value1) {
                    $res['azStatus'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->dataSize) {
            $res['dataSize'] = $this->dataSize;
        }

        if (null !== $this->id) {
            $res['id'] = $this->id;
        }

        if (null !== $this->lastModifiedTime) {
            $res['lastModifiedTime'] = $this->lastModifiedTime;
        }

        if (null !== $this->partitionName) {
            $res['partitionName'] = $this->partitionName;
        }

        if (null !== $this->projectName) {
            $res['projectName'] = $this->projectName;
        }

        if (null !== $this->region) {
            $res['region'] = $this->region;
        }

        if (null !== $this->schemaName) {
            $res['schemaName'] = $this->schemaName;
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
        if (isset($map['azStatus'])) {
            if (!empty($map['azStatus'])) {
                $model->azStatus = [];
                foreach ($map['azStatus'] as $key1 => $value1) {
                    $model->azStatus[$key1] = $value1;
                }
            }
        }

        if (isset($map['dataSize'])) {
            $model->dataSize = $map['dataSize'];
        }

        if (isset($map['id'])) {
            $model->id = $map['id'];
        }

        if (isset($map['lastModifiedTime'])) {
            $model->lastModifiedTime = $map['lastModifiedTime'];
        }

        if (isset($map['partitionName'])) {
            $model->partitionName = $map['partitionName'];
        }

        if (isset($map['projectName'])) {
            $model->projectName = $map['projectName'];
        }

        if (isset($map['region'])) {
            $model->region = $map['region'];
        }

        if (isset($map['schemaName'])) {
            $model->schemaName = $map['schemaName'];
        }

        if (isset($map['tableName'])) {
            $model->tableName = $map['tableName'];
        }

        return $model;
    }
}
