<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\UpdateFactTableRequest\command;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\UpdateFactTableRequest\command\attributes\dependencies;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\UpdateFactTableRequest\command\attributes\relations;

class attributes extends Model
{
    /**
     * @var string
     */
    public $attributeType;

    /**
     * @var int
     */
    public $bizProcessId;

    /**
     * @var string
     */
    public $dataType;

    /**
     * @var dependencies[]
     */
    public $dependencies;

    /**
     * @var string
     */
    public $description;

    /**
     * @var string
     */
    public $displayName;

    /**
     * @var string
     */
    public $fieldLogicFragment;

    /**
     * @var int
     */
    public $id;

    /**
     * @var string
     */
    public $name;

    /**
     * @var bool
     */
    public $partition;

    /**
     * @var bool
     */
    public $primaryKey;

    /**
     * @var relations[]
     */
    public $relations;
    protected $_name = [
        'attributeType' => 'AttributeType',
        'bizProcessId' => 'BizProcessId',
        'dataType' => 'DataType',
        'dependencies' => 'Dependencies',
        'description' => 'Description',
        'displayName' => 'DisplayName',
        'fieldLogicFragment' => 'FieldLogicFragment',
        'id' => 'Id',
        'name' => 'Name',
        'partition' => 'Partition',
        'primaryKey' => 'PrimaryKey',
        'relations' => 'Relations',
    ];

    public function validate()
    {
        if (\is_array($this->dependencies)) {
            Model::validateArray($this->dependencies);
        }
        if (\is_array($this->relations)) {
            Model::validateArray($this->relations);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->attributeType) {
            $res['AttributeType'] = $this->attributeType;
        }

        if (null !== $this->bizProcessId) {
            $res['BizProcessId'] = $this->bizProcessId;
        }

        if (null !== $this->dataType) {
            $res['DataType'] = $this->dataType;
        }

        if (null !== $this->dependencies) {
            if (\is_array($this->dependencies)) {
                $res['Dependencies'] = [];
                $n1 = 0;
                foreach ($this->dependencies as $item1) {
                    $res['Dependencies'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->displayName) {
            $res['DisplayName'] = $this->displayName;
        }

        if (null !== $this->fieldLogicFragment) {
            $res['FieldLogicFragment'] = $this->fieldLogicFragment;
        }

        if (null !== $this->id) {
            $res['Id'] = $this->id;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->partition) {
            $res['Partition'] = $this->partition;
        }

        if (null !== $this->primaryKey) {
            $res['PrimaryKey'] = $this->primaryKey;
        }

        if (null !== $this->relations) {
            if (\is_array($this->relations)) {
                $res['Relations'] = [];
                $n1 = 0;
                foreach ($this->relations as $item1) {
                    $res['Relations'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['AttributeType'])) {
            $model->attributeType = $map['AttributeType'];
        }

        if (isset($map['BizProcessId'])) {
            $model->bizProcessId = $map['BizProcessId'];
        }

        if (isset($map['DataType'])) {
            $model->dataType = $map['DataType'];
        }

        if (isset($map['Dependencies'])) {
            if (!empty($map['Dependencies'])) {
                $model->dependencies = [];
                $n1 = 0;
                foreach ($map['Dependencies'] as $item1) {
                    $model->dependencies[$n1] = dependencies::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['DisplayName'])) {
            $model->displayName = $map['DisplayName'];
        }

        if (isset($map['FieldLogicFragment'])) {
            $model->fieldLogicFragment = $map['FieldLogicFragment'];
        }

        if (isset($map['Id'])) {
            $model->id = $map['Id'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['Partition'])) {
            $model->partition = $map['Partition'];
        }

        if (isset($map['PrimaryKey'])) {
            $model->primaryKey = $map['PrimaryKey'];
        }

        if (isset($map['Relations'])) {
            if (!empty($map['Relations'])) {
                $model->relations = [];
                $n1 = 0;
                foreach ($map['Relations'] as $item1) {
                    $model->relations[$n1] = relations::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
