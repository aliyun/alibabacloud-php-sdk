<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\CreateDimTableRequest;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\CreateDimTableRequest\command\enumValues;

class command extends Model
{
    /**
     * @var int
     */
    public $bizObjectId;

    /**
     * @var string
     */
    public $description;

    /**
     * @var string
     */
    public $displayName;

    /**
     * @var enumValues[]
     */
    public $enumValues;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $periodType;
    protected $_name = [
        'bizObjectId' => 'BizObjectId',
        'description' => 'Description',
        'displayName' => 'DisplayName',
        'enumValues' => 'EnumValues',
        'name' => 'Name',
        'periodType' => 'PeriodType',
    ];

    public function validate()
    {
        if (\is_array($this->enumValues)) {
            Model::validateArray($this->enumValues);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->bizObjectId) {
            $res['BizObjectId'] = $this->bizObjectId;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->displayName) {
            $res['DisplayName'] = $this->displayName;
        }

        if (null !== $this->enumValues) {
            if (\is_array($this->enumValues)) {
                $res['EnumValues'] = [];
                $n1 = 0;
                foreach ($this->enumValues as $item1) {
                    $res['EnumValues'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->periodType) {
            $res['PeriodType'] = $this->periodType;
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
        if (isset($map['BizObjectId'])) {
            $model->bizObjectId = $map['BizObjectId'];
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['DisplayName'])) {
            $model->displayName = $map['DisplayName'];
        }

        if (isset($map['EnumValues'])) {
            if (!empty($map['EnumValues'])) {
                $model->enumValues = [];
                $n1 = 0;
                foreach ($map['EnumValues'] as $item1) {
                    $model->enumValues[$n1] = enumValues::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['PeriodType'])) {
            $model->periodType = $map['PeriodType'];
        }

        return $model;
    }
}
