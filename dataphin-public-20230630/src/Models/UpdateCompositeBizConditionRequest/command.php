<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\UpdateCompositeBizConditionRequest;

use AlibabaCloud\Dara\Model;

class command extends Model
{
    /**
     * @var int
     */
    public $bizEntityId;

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
    public $expression;
    protected $_name = [
        'bizEntityId' => 'BizEntityId',
        'description' => 'Description',
        'displayName' => 'DisplayName',
        'expression' => 'Expression',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->bizEntityId) {
            $res['BizEntityId'] = $this->bizEntityId;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->displayName) {
            $res['DisplayName'] = $this->displayName;
        }

        if (null !== $this->expression) {
            $res['Expression'] = $this->expression;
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
        if (isset($map['BizEntityId'])) {
            $model->bizEntityId = $map['BizEntityId'];
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['DisplayName'])) {
            $model->displayName = $map['DisplayName'];
        }

        if (isset($map['Expression'])) {
            $model->expression = $map['Expression'];
        }

        return $model;
    }
}
