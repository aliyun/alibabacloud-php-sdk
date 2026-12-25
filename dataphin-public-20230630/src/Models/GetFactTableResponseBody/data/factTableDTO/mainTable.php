<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetFactTableResponseBody\data\factTableDTO;

use AlibabaCloud\Dara\Model;

class mainTable extends Model
{
    /**
     * @var string
     */
    public $desc;

    /**
     * @var string
     */
    public $guid;

    /**
     * @var bool
     */
    public $isParamView;

    /**
     * @var int
     */
    public $lastModifierTime;

    /**
     * @var int
     */
    public $projectId;

    /**
     * @var string
     */
    public $tableId;

    /**
     * @var string
     */
    public $tableName;

    /**
     * @var int
     */
    public $tableType;
    protected $_name = [
        'desc' => 'Desc',
        'guid' => 'Guid',
        'isParamView' => 'IsParamView',
        'lastModifierTime' => 'LastModifierTime',
        'projectId' => 'ProjectId',
        'tableId' => 'TableId',
        'tableName' => 'TableName',
        'tableType' => 'TableType',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->desc) {
            $res['Desc'] = $this->desc;
        }

        if (null !== $this->guid) {
            $res['Guid'] = $this->guid;
        }

        if (null !== $this->isParamView) {
            $res['IsParamView'] = $this->isParamView;
        }

        if (null !== $this->lastModifierTime) {
            $res['LastModifierTime'] = $this->lastModifierTime;
        }

        if (null !== $this->projectId) {
            $res['ProjectId'] = $this->projectId;
        }

        if (null !== $this->tableId) {
            $res['TableId'] = $this->tableId;
        }

        if (null !== $this->tableName) {
            $res['TableName'] = $this->tableName;
        }

        if (null !== $this->tableType) {
            $res['TableType'] = $this->tableType;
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
        if (isset($map['Desc'])) {
            $model->desc = $map['Desc'];
        }

        if (isset($map['Guid'])) {
            $model->guid = $map['Guid'];
        }

        if (isset($map['IsParamView'])) {
            $model->isParamView = $map['IsParamView'];
        }

        if (isset($map['LastModifierTime'])) {
            $model->lastModifierTime = $map['LastModifierTime'];
        }

        if (isset($map['ProjectId'])) {
            $model->projectId = $map['ProjectId'];
        }

        if (isset($map['TableId'])) {
            $model->tableId = $map['TableId'];
        }

        if (isset($map['TableName'])) {
            $model->tableName = $map['TableName'];
        }

        if (isset($map['TableType'])) {
            $model->tableType = $map['TableType'];
        }

        return $model;
    }
}
