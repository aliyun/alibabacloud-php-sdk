<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\SetTableStorageTierResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var string
     */
    public $errorMessage;

    /**
     * @var string
     */
    public $partitionSpec;

    /**
     * @var string
     */
    public $schemaName;

    /**
     * @var string
     */
    public $storageTier;

    /**
     * @var string
     */
    public $tableName;
    protected $_name = [
        'errorMessage' => 'errorMessage',
        'partitionSpec' => 'partitionSpec',
        'schemaName' => 'schemaName',
        'storageTier' => 'storageTier',
        'tableName' => 'tableName',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->errorMessage) {
            $res['errorMessage'] = $this->errorMessage;
        }

        if (null !== $this->partitionSpec) {
            $res['partitionSpec'] = $this->partitionSpec;
        }

        if (null !== $this->schemaName) {
            $res['schemaName'] = $this->schemaName;
        }

        if (null !== $this->storageTier) {
            $res['storageTier'] = $this->storageTier;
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
        if (isset($map['errorMessage'])) {
            $model->errorMessage = $map['errorMessage'];
        }

        if (isset($map['partitionSpec'])) {
            $model->partitionSpec = $map['partitionSpec'];
        }

        if (isset($map['schemaName'])) {
            $model->schemaName = $map['schemaName'];
        }

        if (isset($map['storageTier'])) {
            $model->storageTier = $map['storageTier'];
        }

        if (isset($map['tableName'])) {
            $model->tableName = $map['tableName'];
        }

        return $model;
    }
}
