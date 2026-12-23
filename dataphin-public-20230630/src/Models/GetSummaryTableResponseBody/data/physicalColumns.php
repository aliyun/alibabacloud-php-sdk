<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetSummaryTableResponseBody\data;

use AlibabaCloud\Dara\Model;

class physicalColumns extends Model
{
    /**
     * @var string
     */
    public $dataType;

    /**
     * @var string
     */
    public $displayName;

    /**
     * @var int
     */
    public $id;

    /**
     * @var int
     */
    public $joinDimId;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $partitionName;

    /**
     * @var string
     */
    public $sourceColumnName;

    /**
     * @var string
     */
    public $sourceTableName;
    protected $_name = [
        'dataType' => 'DataType',
        'displayName' => 'DisplayName',
        'id' => 'Id',
        'joinDimId' => 'JoinDimId',
        'name' => 'Name',
        'partitionName' => 'PartitionName',
        'sourceColumnName' => 'SourceColumnName',
        'sourceTableName' => 'SourceTableName',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->dataType) {
            $res['DataType'] = $this->dataType;
        }

        if (null !== $this->displayName) {
            $res['DisplayName'] = $this->displayName;
        }

        if (null !== $this->id) {
            $res['Id'] = $this->id;
        }

        if (null !== $this->joinDimId) {
            $res['JoinDimId'] = $this->joinDimId;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->partitionName) {
            $res['PartitionName'] = $this->partitionName;
        }

        if (null !== $this->sourceColumnName) {
            $res['SourceColumnName'] = $this->sourceColumnName;
        }

        if (null !== $this->sourceTableName) {
            $res['SourceTableName'] = $this->sourceTableName;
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
        if (isset($map['DataType'])) {
            $model->dataType = $map['DataType'];
        }

        if (isset($map['DisplayName'])) {
            $model->displayName = $map['DisplayName'];
        }

        if (isset($map['Id'])) {
            $model->id = $map['Id'];
        }

        if (isset($map['JoinDimId'])) {
            $model->joinDimId = $map['JoinDimId'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['PartitionName'])) {
            $model->partitionName = $map['PartitionName'];
        }

        if (isset($map['SourceColumnName'])) {
            $model->sourceColumnName = $map['SourceColumnName'];
        }

        if (isset($map['SourceTableName'])) {
            $model->sourceTableName = $map['SourceTableName'];
        }

        return $model;
    }
}
