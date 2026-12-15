<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\DlfNext\V20250310\Models;

use AlibabaCloud\Dara\Model;

class CleanRoomOutputDelivery extends Model
{
    /**
     * @var string
     */
    public $catalogId;

    /**
     * @var string
     */
    public $databaseName;

    /**
     * @var string
     */
    public $destinationType;

    /**
     * @var string
     */
    public $tableFormat;

    /**
     * @var string
     */
    public $tableId;

    /**
     * @var string
     */
    public $tableName;
    protected $_name = [
        'catalogId' => 'catalogId',
        'databaseName' => 'databaseName',
        'destinationType' => 'destinationType',
        'tableFormat' => 'tableFormat',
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
        if (null !== $this->catalogId) {
            $res['catalogId'] = $this->catalogId;
        }

        if (null !== $this->databaseName) {
            $res['databaseName'] = $this->databaseName;
        }

        if (null !== $this->destinationType) {
            $res['destinationType'] = $this->destinationType;
        }

        if (null !== $this->tableFormat) {
            $res['tableFormat'] = $this->tableFormat;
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
        if (isset($map['catalogId'])) {
            $model->catalogId = $map['catalogId'];
        }

        if (isset($map['databaseName'])) {
            $model->databaseName = $map['databaseName'];
        }

        if (isset($map['destinationType'])) {
            $model->destinationType = $map['destinationType'];
        }

        if (isset($map['tableFormat'])) {
            $model->tableFormat = $map['tableFormat'];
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
