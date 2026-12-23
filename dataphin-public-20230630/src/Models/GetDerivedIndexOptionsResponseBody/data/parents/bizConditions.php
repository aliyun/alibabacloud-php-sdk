<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetDerivedIndexOptionsResponseBody\data\parents;

use AlibabaCloud\Dara\Model;

class bizConditions extends Model
{
    /**
     * @var int
     */
    public $bizConditionId;

    /**
     * @var string
     */
    public $displayName;

    /**
     * @var string
     */
    public $name;
    protected $_name = [
        'bizConditionId' => 'BizConditionId',
        'displayName' => 'DisplayName',
        'name' => 'Name',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->bizConditionId) {
            $res['BizConditionId'] = $this->bizConditionId;
        }

        if (null !== $this->displayName) {
            $res['DisplayName'] = $this->displayName;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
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
        if (isset($map['BizConditionId'])) {
            $model->bizConditionId = $map['BizConditionId'];
        }

        if (isset($map['DisplayName'])) {
            $model->displayName = $map['DisplayName'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        return $model;
    }
}
