<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\DlfNext\V20250310\Models;

use AlibabaCloud\Dara\Model;

class CleanRoomOutputDestination extends Model
{
    /**
     * @var string
     */
    public $catalogId;

    /**
     * @var string
     */
    public $catalogName;

    /**
     * @var string
     */
    public $databaseId;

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
    protected $_name = [
        'catalogId' => 'catalogId',
        'catalogName' => 'catalogName',
        'databaseId' => 'databaseId',
        'databaseName' => 'databaseName',
        'destinationType' => 'destinationType',
        'tableFormat' => 'tableFormat',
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

        if (null !== $this->catalogName) {
            $res['catalogName'] = $this->catalogName;
        }

        if (null !== $this->databaseId) {
            $res['databaseId'] = $this->databaseId;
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

        if (isset($map['catalogName'])) {
            $model->catalogName = $map['catalogName'];
        }

        if (isset($map['databaseId'])) {
            $model->databaseId = $map['databaseId'];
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

        return $model;
    }
}
